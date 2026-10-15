<?php

namespace App\Livewire\Suppliers;

use App\Actions\Payments\RecordSupplierPayment;
use App\Support\Money;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class RecordPayment extends Component
{
    public int $supplierId;

    public string $payment_date = '';

    public $method_id = '';

    public string $amount = '';

    public string $note = '';

    public array $dues = [];

    public function mount($id)
    {
        $this->supplierId = (int) $id;
        $shop = auth()->user()->shop;
        $shop->suppliers()->findOrFail($this->supplierId);

        $this->payment_date = today()->toDateString();
        $this->method_id = $shop->paymentMethods()->where('name', 'Cash')->first()?->id
            ?? $shop->paymentMethods()->first()?->id;

        $this->loadDues();
    }

    private function loadDues()
    {
        $shop = auth()->user()->shop;

        $this->dues = $shop->purchases()
            ->with('supplierPaymentAllocations')
            ->where('supplier_id', $this->supplierId)
            ->where('outstanding_amount', '>', 0)
            ->orderBy('purchase_date')
            ->orderBy('id')
            ->get()
            ->map(function ($purchase) {
                $remaining = $purchase->currentOutstanding();

                return [
                    'purchase_id' => $purchase->id,
                    'reference' => $purchase->reference,
                    'date' => $purchase->purchase_date->format('j M Y'),
                    'outstanding' => $remaining,
                    'allocated' => '0.00',
                    'checked' => false,
                ];
            })
            ->filter(fn ($due) => Money::cmp($due['outstanding'], '0') > 0)
            ->values()
            ->toArray();
    }

    public function updatedAmount()
    {
        $this->applyFifo();
    }

    public function applyFifo()
    {
        $remaining = Money::round($this->amount !== '' ? $this->amount : '0');

        foreach ($this->dues as $i => $due) {
            if (Money::cmp($remaining, '0') <= 0) {
                $this->dues[$i]['allocated'] = '0.00';
                $this->dues[$i]['checked'] = false;
                continue;
            }
            $take = Money::cmp($remaining, $due['outstanding']) >= 0 ? $due['outstanding'] : $remaining;
            $this->dues[$i]['allocated'] = $take;
            $this->dues[$i]['checked'] = true;
            $remaining = Money::sub($remaining, $take);
        }
    }

    public function resetFifo()
    {
        $this->applyFifo();
    }

    public function totalDue(): string
    {
        $total = '0.00';
        foreach ($this->dues as $due) {
            $total = Money::add($total, $due['outstanding']);
        }

        return $total;
    }

    public function allocatedTotal(): string
    {
        $total = '0.00';
        foreach ($this->dues as $due) {
            if ($due['checked']) {
                $total = Money::add($total, (string) ($due['allocated'] ?: 0));
            }
        }

        return $total;
    }

    public function save(RecordSupplierPayment $recordPayment)
    {
        $shop = auth()->user()->shop;

        $allocations = [];
        foreach ($this->dues as $due) {
            if ($due['checked'] && Money::cmp((string) ($due['allocated'] ?: 0), '0') > 0) {
                $allocations[] = [
                    'purchase_id' => $due['purchase_id'],
                    'amount' => Money::round((string) $due['allocated']),
                ];
            }
        }

        try {
            $recordPayment->handle($shop, [
                'supplier_id' => $this->supplierId,
                'amount' => $this->amount !== '' ? $this->amount : '0',
                'payment_method_id' => (int) $this->method_id,
                'payment_date' => $this->payment_date,
                'note' => $this->note !== '' ? $this->note : null,
                'allocations' => $allocations,
            ]);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $field => $messages) {
                foreach ((array) $messages as $message) {
                    $this->addError('form_'.$field, $message);
                }
            }

            return;
        }

        return $this->redirect(route('suppliers.show', ['id' => $this->supplierId]));
    }

    public function render()
    {
        $shop = auth()->user()->shop;
        $supplier = $shop->suppliers()->findOrFail($this->supplierId);

        return view('livewire.suppliers.record-payment', [
            'supplier' => $supplier,
            'methods' => $shop->paymentMethods()->orderBy('name')->get(),
        ]);
    }
}
