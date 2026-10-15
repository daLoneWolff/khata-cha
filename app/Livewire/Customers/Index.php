<?php

namespace App\Livewire\Customers;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';

    public function destroy(int $id)
    {
        $shop = auth()->user()->shop;
        $customer = $shop->customers()->findOrFail($id);

        if ($customer->sales()->exists() || $customer->customerPayments()->exists()) {
            session()->flash('error', 'This customer cannot be deleted because it is used by existing records.');

            return;
        }

        $customer->delete();
        session()->flash('success', 'Customer deleted.');
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        $customers = $shop->customers()
            ->with(['sales.customerPaymentAllocations'])
            ->when($this->search, function ($query) {
                $term = strtolower($this->search);
                $query->where(function ($q) use ($term) {
                    $q->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])
                        ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$term}%"]);
                });
            })
            ->orderBy('name')
            ->get();

        return view('livewire.customers.index', [
            'customers' => $customers,
        ]);
    }
}
