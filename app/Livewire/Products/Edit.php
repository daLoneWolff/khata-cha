<?php

namespace App\Livewire\Products;

use App\Actions\Products\UpdateProduct;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Edit extends Component
{
    use WithFileUploads;

    public int $productId;

    public string $name = '';

    public string $description = '';

    public $category_id = '';

    public $primary_unit_id = '';

    public $secondary_unit_id = '';

    public string $conversion_rate = '';

    public string $default_selling_price = '';

    public string $default_purchase_price = '';

    public string $low_stock_threshold = '';

    public $photo;

    public bool $unitsLocked = false;

    public function mount($id)
    {
        $this->productId = (int) $id;
        $shop = auth()->user()->shop;
        $product = $shop->products()->findOrFail($this->productId);

        $this->name = $product->name;
        $this->description = (string) ($product->description ?? '');
        $this->category_id = $product->category_id;
        $this->primary_unit_id = $product->primary_unit_id;
        $this->secondary_unit_id = $product->secondary_unit_id;
        $this->conversion_rate = (string) ($product->conversion_rate ?? '');
        $this->default_selling_price = (string) $product->default_selling_price;
        $this->default_purchase_price = (string) $product->default_purchase_price;
        $this->low_stock_threshold = (string) $product->low_stock_threshold;
        $this->unitsLocked = $product->stockMovements()->exists();
    }

    public function save(UpdateProduct $updateProduct)
    {
        $shop = auth()->user()->shop;
        $product = $shop->products()->findOrFail($this->productId);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer'],
            'primary_unit_id' => ['required', 'integer'],
            'secondary_unit_id' => ['nullable', 'integer', 'different:primary_unit_id'],
            'conversion_rate' => ['nullable', 'numeric', 'gt:0', 'required_with:secondary_unit_id'],
            'default_selling_price' => ['required', 'numeric', 'min:0'],
            'default_purchase_price' => ['required', 'numeric', 'min:0'],
            'low_stock_threshold' => ['required', 'numeric', 'min:0'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($this->photo) {
            $data['image_path'] = $this->photo->store('products', 'public');
        }

        $updateProduct->handle($product, array_merge($data, [
            'secondary_unit_id' => $data['secondary_unit_id'] ?: null,
            'conversion_rate' => $data['conversion_rate'] ?: null,
        ]));

        return $this->redirect(route('products.show', ['id' => $product->id]));
    }

    public function render()
    {
        $shop = auth()->user()->shop;
        $product = $shop->products()->with(['primaryUnit', 'secondaryUnit'])->findOrFail($this->productId);

        return view('livewire.products.edit', [
            'product' => $product,
            'categories' => $shop->categories()->orderBy('name')->get(),
            'units' => $shop->units()->orderBy('name')->get(),
        ]);
    }
}
