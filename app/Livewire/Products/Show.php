<?php

namespace App\Livewire\Products;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public int $productId;

    public function mount($id)
    {
        $this->productId = (int) $id;
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        $product = $shop->products()
            ->with(['category', 'primaryUnit', 'secondaryUnit'])
            ->findOrFail($this->productId);

        $movements = $product->stockMovements()
            ->orderByDesc('movement_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('livewire.products.show', [
            'product' => $product,
            'movements' => $movements,
        ]);
    }
}
