<?php

namespace App\Livewire\Customers;

use App\Actions\Payments\RecordCustomerPayment;
use App\Support\Money;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class RecordPayment extends Component
{
    public int $customerId;

    public string $payment_date = '';

    public $method_id = '';

    public string $amount = '';

    public string $note = '';

    public array $dues = [];

    public function mount($id)
    {
        $this->customerId = (int) $id;
        $shop = auth()->user()->shop;
        $shop->customers()->findOrFail($this->customerId);

        $this->payment_date = today()->toDateString();
        $this->method_id = $shop->paymentMethods()->where('name', 'Cash')->first()?->id
            ?? $shop->paymentMethods()->first()?->id;

        $this->loadDues();
    }

    private function loadDues()
    {
        $shop = auth()->user()->shop;

        $this->dues = $shop->sales()
            ->with('customerPaymentAllocations')
            ->where('customer_id', $this->customerId)
            ->where('outstanding_amount', '>', 0)
            ->orderBy('sale_date')
            ->orderBy('id')
            ->get()
            ->map(function ($sale) {
                $remaining = $sale->currentOutstanding();

                return [
                    'sale_id' => $sale->id,
                    'reference' => $sale->reference,
                    'date' => $sale->sale_date->format('j M Y'),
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

    public function save(RecordCustomerPayment $recordPayment)
    {
        $shop = auth()->user()->shop;

        $allocations = [];
        foreach ($this->dues as $due) {
            if ($due['checked'] && Money::cmp((string) ($due['allocated'] ?: 0), '0') > 0) {
                $allocations[] = [
                    'sale_id' => $due['sale_id'],
                    'amount' => Money::round((string) $due['allocated']),
                ];
            }
        }

        try {
            $recordPayment->handle($shop, [
                'customer_id' => $this->customerId,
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

        return $this->redirect(route('customers.show', ['id' => $this->customerId]));
    }

    public function render()
    {
        $shop = auth()->user()->shop;
        $customer = $shop->customers()->findOrFail($this->customerId);

        return view('livewire.customers.record-payment', [
            'customer' => $customer,
            'methods' => $shop->paymentMethods()->orderBy('name')->get(),
        ]);
    }
}
