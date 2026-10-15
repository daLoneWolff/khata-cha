<?php

namespace App\Livewire\Customers;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Create extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $phone = '';

    public string $address = '';

    public string $note = '';

    public $photo;

    public function save()
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'note' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($this->photo) {
            $data['image_path'] = $this->photo->store('customers', 'public');
        }
        unset($data['photo']);

        $customer = auth()->user()->shop->customers()->create($data);

        return $this->redirect(route('customers.show', ['id' => $customer->id]));
    }

    public function render()
    {
        return view('livewire.customers.create');
    }
}
