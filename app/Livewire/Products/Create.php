<?php

namespace App\Livewire\Products;

use App\Actions\Products\CreateProduct;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Create extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $item_code = '';

    public string $description = '';

    public $category_id = '';

    public $primary_unit_id = '';

    public $secondary_unit_id = '';

    public string $conversion_rate = '';

    public string $default_selling_price = '';

    public string $default_purchase_price = '';

    public string $opening_stock = '0';

    public $opening_unit_id = '';

    public string $low_stock_threshold = '0';

    public $photo;

    public function updatedPrimaryUnitId($value)
    {
        if (! $this->opening_unit_id) {
            $this->opening_unit_id = $value;
        }
        if ((string) $this->secondary_unit_id === (string) $value) {
            $this->secondary_unit_id = '';
        }
    }

    public function save(CreateProduct $createProduct)
    {
        $shop = auth()->user()->shop;

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'item_code' => ['required', 'string', 'max:100', Rule::unique('products')->where('shop_id', $shop->id)],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'integer'],
            'primary_unit_id' => ['required', 'integer'],
            'secondary_unit_id' => ['nullable', 'integer', 'different:primary_unit_id'],
            'conversion_rate' => ['nullable', 'numeric', 'gt:0', 'required_with:secondary_unit_id'],
            'default_selling_price' => ['required', 'numeric', 'min:0'],
            'default_purchase_price' => ['required', 'numeric', 'min:0'],
            'opening_stock' => ['required', 'numeric', 'min:0'],
            'opening_unit_id' => ['required', 'integer'],
            'low_stock_threshold' => ['required', 'numeric', 'min:0'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $this->photo ? $this->photo->store('products', 'public') : null;

        $product = $createProduct->handle($shop, array_merge($data, [
            'image_path' => $imagePath,
            'secondary_unit_id' => $data['secondary_unit_id'] ?: null,
            'conversion_rate' => $data['conversion_rate'] ?: null,
        ]));

        return $this->redirect(route('products.show', ['id' => $product->id]));
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        return view('livewire.products.create', [
            'categories' => $shop->categories()->orderBy('name')->get(),
            'units' => $shop->units()->orderBy('name')->get(),
        ]);
    }
}
