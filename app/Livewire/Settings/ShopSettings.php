<?php

namespace App\Livewire\Settings;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ShopSettings extends Component
{
    public string $name = '';

    public string $address = '';

    public string $phone = '';

    public function mount()
    {
        $shop = auth()->user()->shop;
        $this->name = $shop->name;
        $this->address = (string) ($shop->address ?? '');
        $this->phone = (string) ($shop->phone ?? '');
    }

    public function save()
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        auth()->user()->shop->update($data);
        session()->flash('success', 'Shop settings saved.');
    }

    public function render()
    {
        return view('livewire.settings.shop-settings', [
            'shop' => auth()->user()->shop,
        ]);
    }
}
