<?php

namespace App\Livewire\Suppliers;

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
            $data['image_path'] = $this->photo->store('suppliers', 'public');
        }
        unset($data['photo']);

        $supplier = auth()->user()->shop->suppliers()->create($data);

        return $this->redirect(route('suppliers.show', ['id' => $supplier->id]));
    }

    public function render()
    {
        return view('livewire.suppliers.create');
    }
}
