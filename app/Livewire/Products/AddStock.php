<?php

namespace App\Livewire\Products;

use App\Actions\Products\RecordStockAddition;
use App\Support\Quantity;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class AddStock extends Component
{
    public int $productId;

    public string $quantity = '';

    public $unit_id = '';

    public string $addition_date = '';

    public string $remark = '';

    public function mount($id)
    {
        $this->productId = (int) $id;
        $shop = auth()->user()->shop;
        $product = $shop->products()->findOrFail($this->productId);

        $this->unit_id = $product->primary_unit_id;
        $this->addition_date = today()->toDateString();
    }

    public function save(RecordStockAddition $recordStockAddition)
    {
        $shop = auth()->user()->shop;
        $product = $shop->products()->findOrFail($this->productId);

        $recordStockAddition->handle($product, [
            'quantity' => $this->quantity,
            'unit_id' => $this->unit_id,
            'addition_date' => $this->addition_date,
            'remark' => $this->remark ?: null,
        ]);

        return $this->redirect(route('products.show', ['id' => $product->id]));
    }

    public function render()
    {
        $shop = auth()->user()->shop;
        $product = $shop->products()->with(['primaryUnit', 'secondaryUnit'])->findOrFail($this->productId);

        $unit = $shop->units()->find($this->unit_id);
        $isPrimary = $unit && (int) $unit->id === (int) $product->primary_unit_id;
        $baseQty = is_numeric($this->quantity) && $this->quantity > 0 && $unit
            ? Quantity::toBase((string) $this->quantity, $product->conversion_rate, $isPrimary)
            : '0.0000';

        return view('livewire.products.add-stock', [
            'product' => $product,
            'unit' => $unit,
            'baseQty' => $baseQty,
            'newStock' => Quantity::add((string) $product->current_stock, $baseQty),
        ]);
    }
}
