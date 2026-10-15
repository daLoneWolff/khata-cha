<?php

namespace App\Livewire\Suppliers;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';

    public function destroy(int $id)
    {
        $shop = auth()->user()->shop;
        $supplier = $shop->suppliers()->findOrFail($id);

        if ($supplier->purchases()->exists() || $supplier->supplierPayments()->exists()) {
            session()->flash('error', 'This supplier cannot be deleted because it is used by existing records.');

            return;
        }

        $supplier->delete();
        session()->flash('success', 'Supplier deleted.');
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        $suppliers = $shop->suppliers()
            ->with(['purchases.supplierPaymentAllocations'])
            ->when($this->search, function ($query) {
                $term = strtolower($this->search);
                $query->where(function ($q) use ($term) {
                    $q->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])
                        ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$term}%"]);
                });
            })
            ->orderBy('name')
            ->get();

        return view('livewire.suppliers.index', [
            'suppliers' => $suppliers,
        ]);
    }
}
