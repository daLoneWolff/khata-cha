<?php

namespace App\Livewire\Reports;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class StockReport extends Component
{
    public $category_id = '';

    public string $status = '';

    public function render()
    {
        $shop = auth()->user()->shop;

        $products = $shop->products()
            ->with(['category', 'primaryUnit', 'stockMovements'])
            ->when($this->category_id !== '', fn ($q) => $q->where('category_id', $this->category_id))
            ->orderBy('name')
            ->get();

        $rows = [];
        $inStock = 0;
        $lowStock = 0;
        $outOfStock = 0;

        foreach ($products as $product) {
            $status = $product->stockStatus();
            if ($status === 'in_stock') {
                $inStock++;
            } elseif ($status === 'low_stock') {
                $lowStock++;
            } else {
                $outOfStock++;
            }

            if ($this->status !== '' && $status !== $this->status) {
                continue;
            }

            $opening = '0.0000';
            foreach ($product->stockMovements as $movement) {
                if ($movement->movement_type === \App\Models\StockMovement::TYPE_OPENING) {
                    $opening = \App\Support\Quantity::add($opening, (string) $movement->base_quantity);
                }
            }

            $rows[] = ['product' => $product, 'status' => $status, 'opening' => $opening];
        }

        return view('livewire.reports.stock-report', [
            'rows' => $rows,
            'inStock' => $inStock,
            'lowStock' => $lowStock,
            'outOfStock' => $outOfStock,
            'categories' => $shop->categories()->orderBy('name')->get(),
        ]);
    }
}
