<?php

namespace App\Livewire\Assistant;

use App\Actions\Purchases\CreatePurchase;
use App\Models\AssistantDraft;
use App\Models\Product;
use App\Services\Assistant\AiExtractor;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithFileUploads;

    public array $uploads = [];

    public string $message = '';

    public array $conversation = [];

    public string $step = 'chat';

    public ?int $draftId = null;

    public string $errorMessage = '';

    public string $savedReference = '';

    public array $draftMeta = [];

    // Review form — these map directly into CreatePurchase.
    public $supplier_id = '';

    public string $bill_number = '';

    public string $bill_date = '';

    public string $due_date = '';

    public array $lines = [];

    public string $paid_amount = '';

    public $payment_method_id = '';

    public string $note = '';

    public function mount()
    {
        $this->bill_date = today()->toDateString();
        $this->payment_method_id = auth()->user()->shop->paymentMethods()->where('name', 'Cash')->first()?->id
            ?? auth()->user()->shop->paymentMethods()->first()?->id;
    }

    public function send(AiExtractor $extractor)
    {
        $this->errorMessage = '';

        if (! config('assistant.enabled')) {
            $this->addError('uploads', 'The AI Record Assistant is disabled for this shop.');

            return;
        }

        $maxFiles = (int) config('assistant.upload.max_files');
        $maxKb = (int) config('assistant.upload.max_kb');
        $mimes = implode(',', (array) config('assistant.upload.mimes'));

        $this->validate([
            'uploads' => ['required', 'array', 'min:1', "max:{$maxFiles}"],
            'uploads.*' => ['file', "mimetypes:{$mimes}", "max:{$maxKb}"],
        ], [
            'uploads.required' => 'Attach at least one bill photo.',
            'uploads.max' => "You can attach at most {$maxFiles} images at a time.",
            'uploads.*.mimetypes' => 'Only JPG, PNG, WebP, HEIC and HEIF bill photos can be read.',
            'uploads.*.max' => 'Each image must be smaller than '.round($maxKb / 1024).' MB.',
        ]);

        $shop = auth()->user()->shop;
        $message = trim($this->message) !== '' ? trim($this->message) : 'Please record this supplier bill as a purchase.';
        $names = array_map(fn ($upload) => $upload->getClientOriginalName(), $this->uploads);

        $this->conversation[] = [
            'role' => 'user',
            'text' => $message,
            'files' => $names,
        ];

        $draft = $shop->assistantDrafts()->create([
            'user_id' => auth()->id(),
            'type' => 'purchase',
            'status' => AssistantDraft::STATUS_EXTRACTING,
            'source_filename' => implode(', ', $names),
        ]);

        try {
            $paths = [];
            foreach ($this->uploads as $upload) {
                $paths[] = $upload->store('assistant/'.$shop->id, 'local');
            }
            $draft->update(['source_paths' => $paths]);

            $extracted = $extractor->extract($paths, $message);

            $draft->update([
                'extracted' => $extracted->toArray(),
                'confidence' => $extracted->confidence,
                'status' => AssistantDraft::STATUS_READY,
            ]);

            $this->conversation[] = [
                'role' => 'assistant',
                'text' => 'I read '.count($paths).' bill image(s) and found '.count($extracted->lines).' item(s). '.
                    ($extracted->supplierName !== '' ? "Supplier looks like {$extracted->supplierName}. " : '').
                    'Please review everything before anything is saved.',
                'draft_id' => $draft->id,
            ];
        } catch (Throwable $e) {
            $draft->update([
                'status' => AssistantDraft::STATUS_FAILED,
                'error_message' => $e->getMessage(),
            ]);

            $this->errorMessage = $e->getMessage();
            $this->conversation[] = [
                'role' => 'assistant',
                'text' => 'I could not finish reading that bill. '.$e->getMessage(),
            ];
        }

        $this->message = '';
        $this->uploads = [];
    }

    public function openDraft(int $id)
    {
        $shop = auth()->user()->shop;
        $draft = $shop->assistantDrafts()
            ->whereIn('status', [AssistantDraft::STATUS_READY, AssistantDraft::STATUS_REVIEWED])
            ->findOrFail($id);

        $data = $draft->extracted ?? [];
        $this->draftId = $draft->id;
        $this->draftMeta = [
            'bill_number' => $data['bill_number'] ?? null,
            'confidence' => $draft->confidence,
        ];

        $supplierName = strtolower(trim((string) ($data['supplier_name'] ?? '')));
        $supplier = $supplierName === '' ? null : ($shop->suppliers()
            ->whereRaw('LOWER(name) = ?', [$supplierName])->first()
            ?? $shop->suppliers()->whereRaw('LOWER(name) LIKE ?', ["%{$supplierName}%"])->first());
        $this->supplier_id = $supplier?->id ?? '';

        $this->bill_number = (string) ($data['bill_number'] ?? '');
        $this->bill_date = (string) ($data['bill_date'] ?? today()->toDateString());
        $this->due_date = (string) ($data['due_date'] ?? '');
        $this->paid_amount = (string) ($data['paid_amount'] ?? '0.00');
        $this->note = (string) ($data['notes'] ?? '');

        $products = $shop->products()->with(['primaryUnit', 'secondaryUnit'])->get();
        $this->lines = [];
        foreach ($data['lines'] ?? [] as $line) {
            $product = $this->matchProduct($products, (string) ($line['name'] ?? ''));
            $unitName = strtolower(trim((string) ($line['unit'] ?? '')));
            $unitId = '';

            if ($product) {
                $unitId = (int) $product->primary_unit_id;
                if ($product->secondaryUnit && $unitName !== ''
                    && strtolower((string) $product->secondaryUnit->name) === $unitName) {
                    $unitId = (int) $product->secondary_unit_id;
                }
            }

            $this->lines[] = [
                'product_id' => $product?->id ?? '',
                'name' => (string) ($line['name'] ?? ''),
                'code' => $product?->item_code ?? '',
                'qty' => (string) ($line['quantity'] ?? '1'),
                'unit_id' => $unitId,
                'unit_price' => (string) ($line['unit_price'] ?? '0.00'),
                'matched' => $product !== null,
            ];
        }

        $draft->update(['status' => AssistantDraft::STATUS_REVIEWED]);
        $this->errorMessage = '';
        $this->step = 'review';
    }

    public function removeUpload(int $index)
    {
        unset($this->uploads[$index]);
        $this->uploads = array_values($this->uploads);
    }

    public function addLine()
    {
        $this->lines[] = [
            'product_id' => '',
            'name' => '',
            'code' => '',
            'qty' => '1',
            'unit_id' => '',
            'unit_price' => '0.00',
            'matched' => false,
        ];
    }

    public function removeLine(int $index)
    {
        unset($this->lines[$index]);
        $this->lines = array_values($this->lines);
    }

    public function confirmDraft()
    {
        $this->errorMessage = '';
        $this->validate([
            'supplier_id' => ['required', 'integer'],
            'bill_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.product_id' => ['required', 'integer'],
            'lines.*.qty' => ['required', 'numeric', 'gt:0'],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_method_id' => ['nullable', 'integer'],
            'note' => ['nullable', 'string'],
        ]);

        $shop = auth()->user()->shop;
        $draft = $shop->assistantDrafts()->findOrFail($this->draftId);

        $payments = [];
        if (is_numeric($this->paid_amount) && (float) $this->paid_amount > 0) {
            $this->validate(['payment_method_id' => ['required', 'integer']]);

            $payments[] = [
                'payment_method_id' => (int) $this->payment_method_id,
                'amount' => (string) $this->paid_amount,
                'payment_date' => $this->bill_date,
                'note' => null,
            ];
        }

        $data = [
            'supplier_id' => (int) $this->supplier_id,
            'purchase_date' => $this->bill_date,
            'due_date' => $this->due_date !== '' ? $this->due_date : null,
            'note' => trim(($this->note !== '' ? $this->note.' ' : '').($this->bill_number !== '' ? 'Bill '.$this->bill_number : '')),
            'lines' => [],
            'payments' => $payments,
        ];

        foreach ($this->lines as $line) {
            $data['lines'][] = [
                'product_id' => (int) $line['product_id'],
                'quantity' => (string) $line['qty'],
                'unit_id' => (int) $line['unit_id'],
                'unit_price' => (string) $line['unit_price'],
            ];
        }

        try {
            $purchase = app(CreatePurchase::class)->handle($shop, $data);
        } catch (ValidationException $e) {
            $this->setErrorBag($e->errors());
            $this->errorMessage = 'Please check the highlighted fields before saving.';

            return;
        }

        $draft->update([
            'status' => AssistantDraft::STATUS_SAVED,
            'linked_type' => 'Purchase',
            'linked_id' => $purchase->id,
        ]);

        $this->savedReference = $purchase->reference;
        $this->step = 'success';
    }

    public function discardDraft()
    {
        if ($this->draftId) {
            auth()->user()->shop->assistantDrafts()
                ->where('id', $this->draftId)
                ->where('status', AssistantDraft::STATUS_REVIEWED)
                ->update(['status' => AssistantDraft::STATUS_DISCARDED]);
        }

        $this->draftId = null;
        $this->errorMessage = '';
        $this->step = 'chat';
    }

    public function backToChat()
    {
        $this->step = 'chat';
        $this->errorMessage = '';
    }

    public function startNew()
    {
        $this->reset([
            'conversation', 'uploads', 'message', 'errorMessage', 'draftId',
            'supplier_id', 'bill_number', 'bill_date', 'due_date', 'lines',
            'paid_amount', 'note', 'savedReference', 'draftMeta',
        ]);
        $this->mount();
        $this->step = 'chat';
    }

    private function matchProduct(Collection $products, string $name): ?Product
    {
        $name = strtolower(trim($name));
        if ($name === '') {
            return null;
        }

        return $products->first(fn (Product $product) => strtolower($product->name) === $name)
            ?? $products->first(fn (Product $product) => str_contains(strtolower($product->name), $name)
                || str_contains($name, strtolower($product->name)))
            ?? $products->first(fn (Product $product) => strtolower((string) $product->item_code) === $name);
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        return view('livewire.assistant.index', [
            'suppliers' => $shop->suppliers()->orderBy('name')->get(),
            'products' => $shop->products()->with(['primaryUnit', 'secondaryUnit'])->orderBy('name')->get(),
            'paymentMethods' => $shop->paymentMethods()->orderBy('name')->get(),
            'drafts' => $shop->assistantDrafts()->latest()->limit(10)->get(),
            'assistantEnabled' => (bool) config('assistant.enabled'),
            'geminiConfigured' => (string) config('assistant.ai.primary.key') !== '',
        ]);
    }
}
