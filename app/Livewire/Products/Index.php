<?php

namespace App\Livewire\Products;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';

    public function destroy(int $id)
    {
        $shop = auth()->user()->shop;
        $product = $shop->products()->findOrFail($id);

        if ($product->stockMovements()->exists()) {
            session()->flash('error', 'This product cannot be deleted because it is used by existing records.');

            return;
        }

        $product->delete();
        session()->flash('success', 'Product deleted.');
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        $products = $shop->products()
            ->with(['category', 'primaryUnit'])
            ->when($this->search, function ($query) {
                $term = strtolower($this->search);
                $query->where(function ($q) use ($term) {
                    $q->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])
                        ->orWhereRaw('LOWER(item_code) LIKE ?', ["%{$term}%"]);
                });
            })
            ->orderBy('name')
            ->get();

        return view('livewire.products.index', [
            'products' => $products,
        ]);
    }
}
