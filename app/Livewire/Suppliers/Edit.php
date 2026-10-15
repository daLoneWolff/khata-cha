<?php

namespace App\Livewire\Suppliers;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Edit extends Component
{
    use WithFileUploads;

    public int $supplierId;

    public $photo;

    public string $name = '';

    public string $phone = '';

    public string $address = '';

    public string $note = '';

    public function mount($id)
    {
        $this->supplierId = (int) $id;
        $supplier = auth()->user()->shop->suppliers()->findOrFail($this->supplierId);

        $this->name = $supplier->name;
        $this->phone = $supplier->phone;
        $this->address = (string) ($supplier->address ?? '');
        $this->note = (string) ($supplier->note ?? '');
    }

    public function save()
    {
        $supplier = auth()->user()->shop->suppliers()->findOrFail($this->supplierId);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'note' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($this->photo) {
            $data['image_path'] = $this->photo->store('suppliers', 'public');
        }
        unset($data['photo']);

        $supplier->update($data);

        return $this->redirect(route('suppliers.show', ['id' => $supplier->id]));
    }

    public function render()
    {
        $supplier = auth()->user()->shop->suppliers()->findOrFail($this->supplierId);

        return view('livewire.suppliers.edit', [
            'supplier' => $supplier,
        ]);
    }
}
