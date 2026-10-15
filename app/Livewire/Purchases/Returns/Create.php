<?php

namespace App\Livewire\Purchases\Returns;

use App\Actions\Returns\CreatePurchaseReturn;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Create extends Component
{
    public $purchase_id = '';

    public string $return_date = '';

    public string $note = '';

    public array $items = [];

    public $refund_method_id = '';

    public function mount()
    {
        $this->return_date = today()->toDateString();
        $shop = auth()->user()->shop;
        $this->refund_method_id = $shop->paymentMethods()->where('name', 'Cash')->first()?->id
            ?? $shop->paymentMethods()->first()?->id;
    }

    public function updatedPurchaseId()
    {
        $this->loadItems();
    }

    private function loadItems()
    {
        $shop = auth()->user()->shop;
        $this->items = [];

        if ($this->purchase_id === '') {
            return;
        }

        $purchase = $shop->purchases()->with(['lines.product', 'supplier'])->findOrFail($this->purchase_id);

        $returned = \App\Models\PurchaseReturnLine::whereIn('purchase_line_id', $purchase->lines->pluck('id'))
            ->selectRaw('purchase_line_id, SUM(base_quantity) as returned')
            ->groupBy('purchase_line_id')
            ->pluck('returned', 'purchase_line_id');

        foreach ($purchase->lines as $line) {
            $remaining = Quantity::sub((string) $line->base_quantity, (string) ($returned[$line->id] ?? '0'));
            if (Quantity::cmp($remaining, '0') <= 0) {
                continue;
            }
            $this->items[] = [
                'purchase_line_id' => $line->id,
                'code' => $line->product->item_code,
                'name' => $line->product_name_snapshot,
                'sold' => Quantity::trim($line->quantity).' '.$line->unit_name_snapshot,
                'remaining' => $remaining,
                'unit' => $line->unit_name_snapshot,
                'price' => (string) $line->unit_price,
                'qty' => '',
                'checked' => false,
            ];
        }
    }

    public function total(): string
    {
        $total = '0.00';
        foreach ($this->items as $item) {
            if ($item['checked'] && is_numeric($item['qty']) && $item['qty'] > 0) {
                $total = Money::add($total, Money::mul((string) $item['qty'], $item['price']));
            }
        }

        return $total;
    }

    public function refundPreview(): string
    {
        if ($this->purchase_id === '') {
            return '0.00';
        }
        $shop = auth()->user()->shop;
        $purchase = $shop->purchases()->with('supplierPaymentAllocations')->find($this->purchase_id);
        if (! $purchase) {
            return '0.00';
        }
        $payable = Money::sub((string) $purchase->outstanding_amount, (string) $purchase->supplierPaymentAllocations->sum('amount'));
        $payable = Money::cmp($payable, '0') < 0 ? '0.00' : $payable;
        $excess = Money::sub($this->total(), $payable);

        return Money::cmp($excess, '0') > 0 ? $excess : '0.00';
    }

    public function save(CreatePurchaseReturn $createPurchaseReturn)
    {
        $shop = auth()->user()->shop;

        $lines = [];
        foreach ($this->items as $item) {
            if ($item['checked'] && is_numeric($item['qty']) && $item['qty'] > 0) {
                $lines[] = [
                    'purchase_line_id' => $item['purchase_line_id'],
                    'quantity' => (string) $item['qty'],
                ];
            }
        }

        try {
            $return = $createPurchaseReturn->handle($shop, [
                'purchase_id' => (int) $this->purchase_id,
                'return_date' => $this->return_date,
                'note' => $this->note !== '' ? $this->note : null,
                'refund_method_id' => $this->refund_method_id !== '' ? (int) $this->refund_method_id : null,
                'lines' => $lines,
            ]);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $field => $messages) {
                foreach ((array) $messages as $message) {
                    $this->addError('form_'.$field, $message);
                }
            }

            return;
        }

        return $this->redirect(route('purchases.returns.show', ['id' => $return->id]));
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        return view('livewire.purchases.returns.create', [
            'purchases' => $shop->purchases()->with('supplier')->orderByDesc('purchase_date')->orderByDesc('id')->get(),
            'methods' => $shop->paymentMethods()->orderBy('name')->get(),
        ]);
    }
}
