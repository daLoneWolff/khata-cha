<?php

namespace App\Livewire\Sales;

use App\Actions\Sales\CreateSale;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Create extends Component
{
    public $customer_id = '';

    public string $sale_date = '';

    public string $due_date = '';

    public string $note = '';

    public string $search = '';

    public bool $searchOpen = false;

    public array $lines = [];

    public $pay_method_id = '';

    public string $pay_amount = '';

    public array $payments = [];

    public function mount()
    {
        $this->sale_date = today()->toDateString();
        $shop = auth()->user()->shop;
        $this->pay_method_id = $shop->paymentMethods()->where('name', 'Cash')->first()?->id
            ?? $shop->paymentMethods()->first()?->id;
    }

    public function searchResults()
    {
        $shop = auth()->user()->shop;
        $term = strtolower(trim($this->search));
        if (strlen($term) < 1) {
            return collect();
        }

        return $shop->products()
            ->with(['primaryUnit', 'secondaryUnit'])
            ->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(item_code) LIKE ?', ["%{$term}%"]);
            })
            ->orderBy('name')
            ->limit(6)
            ->get();
    }

    public function addProduct(int $id)
    {
        $shop = auth()->user()->shop;
        $product = $shop->products()->with(['primaryUnit', 'secondaryUnit'])->findOrFail($id);

        foreach ($this->lines as $line) {
            if ($line['product_id'] === $product->id) {
                $this->searchOpen = false;
                $this->search = '';

                return;
            }
        }

        $this->lines[] = [
            'product_id' => $product->id,
            'code' => $product->item_code,
            'name' => $product->name,
            'primary_unit_id' => $product->primary_unit_id,
            'primary_unit' => $product->primaryUnit->name,
            'secondary_unit_id' => $product->secondary_unit_id,
            'secondary_unit' => $product->secondaryUnit?->name,
            'conv' => $product->conversion_rate,
            'stock' => (string) $product->current_stock,
            'qty' => '1',
            'unit_id' => $product->primary_unit_id,
            'unit_price' => (string) $product->default_selling_price,
        ];
        $this->searchOpen = false;
        $this->search = '';
    }

    public function removeLine(int $index)
    {
        unset($this->lines[$index]);
        $this->lines = array_values($this->lines);
    }

    public function updatedLines($value, $key)
    {
        [$index, $field] = explode('.', $key);
        if ($field === 'unit_id') {
            $line = &$this->lines[$index];
            $product = auth()->user()->shop->products()->findOrFail($line['product_id']);
            if ((int) $value === (int) $product->primary_unit_id || ! $product->secondary_unit_id) {
                $line['unit_price'] = (string) $product->default_selling_price;
            } else {
                $line['unit_price'] = Money::round(bcdiv((string) $product->default_selling_price, (string) $product->conversion_rate, 6));
            }
        }
    }

    public function lineTotal(array $line): string
    {
        return Money::mul((string) ($line['qty'] ?: 0), (string) ($line['unit_price'] ?: 0));
    }

    public function subtotal(): string
    {
        $total = '0.00';
        foreach ($this->lines as $line) {
            $total = Money::add($total, $this->lineTotal($line));
        }

        return $total;
    }

    public function paidTotal(): string
    {
        $paid = '0.00';
        foreach ($this->payments as $payment) {
            $paid = Money::add($paid, (string) ($payment['amount'] ?: 0));
        }

        return $paid;
    }

    public function outstanding(): string
    {
        return Money::sub($this->subtotal(), $this->paidTotal());
    }

    public function addPayment()
    {
        $amount = (string) ($this->pay_amount ?: 0);
        if (Money::cmp($amount, '0') <= 0 || Money::cmp($amount, $this->outstanding()) > 0) {
            return;
        }

        $method = auth()->user()->shop->paymentMethods()->findOrFail($this->pay_method_id);
        $this->payments[] = [
            'payment_method_id' => $method->id,
            'method' => $method->name,
            'amount' => Money::round($amount),
            'payment_date' => $this->sale_date,
        ];
        $this->pay_amount = '';
    }

    public function removePayment(int $index)
    {
        unset($this->payments[$index]);
        $this->payments = array_values($this->payments);
    }

    public function complete(CreateSale $createSale)
    {
        $shop = auth()->user()->shop;

        $lines = [];
        foreach ($this->lines as $line) {
            $lines[] = [
                'product_id' => $line['product_id'],
                'quantity' => (string) ($line['qty'] ?: 0),
                'unit_id' => (int) $line['unit_id'],
                'unit_price' => (string) ($line['unit_price'] ?: 0),
            ];
        }

        $payments = [];
        foreach ($this->payments as $payment) {
            $payments[] = [
                'payment_method_id' => $payment['payment_method_id'],
                'amount' => $payment['amount'],
                'payment_date' => $payment['payment_date'],
                'note' => null,
            ];
        }

        try {
            $sale = $createSale->handle($shop, [
                'customer_id' => $this->customer_id !== '' ? (int) $this->customer_id : null,
                'sale_date' => $this->sale_date ?: today()->toDateString(),
                'due_date' => $this->due_date !== '' ? $this->due_date : null,
                'note' => $this->note !== '' ? $this->note : null,
                'lines' => $lines,
                'payments' => $payments,
            ]);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $field => $messages) {
                foreach ((array) $messages as $message) {
                    $this->addError('form_'.$field, $message);
                }
            }

            return;
        }

        return $this->redirect(route('sales.show', ['id' => $sale->id]));
    }

    public function stockNote(array $line): array
    {
        $product = auth()->user()->shop->products()->find($line['product_id']);
        if (! $product) {
            return [false, 'Product no longer available.'];
        }
        $isPrimary = (int) $line['unit_id'] === (int) $product->primary_unit_id;
        $need = Quantity::toBase((string) ($line['qty'] ?: 0), $product->conversion_rate, $isPrimary);
        $ok = Quantity::cmp((string) $product->current_stock, $need) >= 0;

        return [$ok, $ok
            ? 'Stock impact: -'.Quantity::trim($need).' '.$product->primaryUnit->name
            : 'Insufficient stock. Available: '.Quantity::trim($product->current_stock).' '.$product->primaryUnit->name.'.'];
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        return view('livewire.sales.create', [
            'customers' => $shop->customers()->orderBy('name')->get(),
            'methods' => $shop->paymentMethods()->orderBy('name')->get(),
            'results' => $this->searchResults(),
        ]);
    }
}
