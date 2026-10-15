<?php

namespace App\Livewire\Sales\Returns;

use App\Actions\Returns\CreateSaleReturn;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Create extends Component
{
    public $sale_id = '';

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

    public function updatedSaleId()
    {
        $this->loadItems();
    }

    private function loadItems()
    {
        $shop = auth()->user()->shop;
        $this->items = [];

        if ($this->sale_id === '') {
            return;
        }

        $sale = $shop->sales()->with(['lines.product', 'customer'])->findOrFail($this->sale_id);

        $returned = \App\Models\SaleReturnLine::whereIn('sale_line_id', $sale->lines->pluck('id'))
            ->selectRaw('sale_line_id, SUM(base_quantity) as returned')
            ->groupBy('sale_line_id')
            ->pluck('returned', 'sale_line_id');

        foreach ($sale->lines as $line) {
            $remaining = Quantity::sub((string) $line->base_quantity, (string) ($returned[$line->id] ?? '0'));
            if (Quantity::cmp($remaining, '0') <= 0) {
                continue;
            }
            $this->items[] = [
                'sale_line_id' => $line->id,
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
        if ($this->sale_id === '') {
            return '0.00';
        }
        $shop = auth()->user()->shop;
        $sale = $shop->sales()->with('customerPaymentAllocations')->find($this->sale_id);
        if (! $sale) {
            return '0.00';
        }
        $receivable = Money::sub((string) $sale->outstanding_amount, (string) $sale->customerPaymentAllocations->sum('amount'));
        $receivable = Money::cmp($receivable, '0') < 0 ? '0.00' : $receivable;
        $excess = Money::sub($this->total(), $receivable);

        return Money::cmp($excess, '0') > 0 ? $excess : '0.00';
    }

    public function save(CreateSaleReturn $createSaleReturn)
    {
        $shop = auth()->user()->shop;

        $lines = [];
        foreach ($this->items as $item) {
            if ($item['checked'] && is_numeric($item['qty']) && $item['qty'] > 0) {
                $lines[] = [
                    'sale_line_id' => $item['sale_line_id'],
                    'quantity' => (string) $item['qty'],
                ];
            }
        }

        try {
            $return = $createSaleReturn->handle($shop, [
                'sale_id' => (int) $this->sale_id,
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

        return $this->redirect(route('sales.returns.show', ['id' => $return->id]));
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        return view('livewire.sales.returns.create', [
            'sales' => $shop->sales()->with('customer')->orderByDesc('sale_date')->orderByDesc('id')->get(),
            'methods' => $shop->paymentMethods()->orderBy('name')->get(),
        ]);
    }
}
