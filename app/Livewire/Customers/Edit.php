<?php

namespace App\Livewire\Customers;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Edit extends Component
{
    use WithFileUploads;

    public int $customerId;

    public string $name = '';

    public string $phone = '';

    public string $address = '';

    public string $note = '';

    public $photo;

    public function mount($id)
    {
        $this->customerId = (int) $id;
        $customer = auth()->user()->shop->customers()->findOrFail($this->customerId);

        $this->name = $customer->name;
        $this->phone = $customer->phone;
        $this->address = (string) ($customer->address ?? '');
        $this->note = (string) ($customer->note ?? '');
    }

    public function save()
    {
        $customer = auth()->user()->shop->customers()->findOrFail($this->customerId);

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

        $customer->update($data);

        return $this->redirect(route('customers.show', ['id' => $customer->id]));
    }

    public function render()
    {
        $customer = auth()->user()->shop->customers()->findOrFail($this->customerId);

        return view('livewire.customers.edit', [
            'customer' => $customer,
        ]);
    }
}
