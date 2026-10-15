<?php

namespace App\Livewire\Purchases;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';

    public string $from = '';

    public string $to = '';

    public function render()
    {
        $shop = auth()->user()->shop;

        $purchases = $shop->purchases()
            ->with('supplier')
            ->when($this->search, function ($query) {
                $term = strtolower($this->search);
                $query->where(function ($q) use ($term) {
                    $q->whereRaw('LOWER(reference) LIKE ?', ["%{$term}%"])
                        ->orWhereHas('supplier', function ($sq) use ($term) {
                            $sq->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"]);
                        });
                });
            })
            ->when($this->from !== '', fn ($query) => $query->whereDate('purchase_date', '>=', $this->from))
            ->when($this->to !== '', fn ($query) => $query->whereDate('purchase_date', '<=', $this->to))
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->get();

        return view('livewire.purchases.index', [
            'purchases' => $purchases,
        ]);
    }
}
