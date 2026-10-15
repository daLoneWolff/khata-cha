<?php

namespace App\Livewire\Sales;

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

        $sales = $shop->sales()
            ->with('customer')
            ->when($this->search, function ($query) {
                $term = strtolower($this->search);
                $query->where(function ($q) use ($term) {
                    $q->whereRaw('LOWER(reference) LIKE ?', ["%{$term}%"])
                        ->orWhereHas('customer', function ($cq) use ($term) {
                            $cq->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"]);
                        });
                });
            })
            ->when($this->from !== '', fn ($query) => $query->whereDate('sale_date', '>=', $this->from))
            ->when($this->to !== '', fn ($query) => $query->whereDate('sale_date', '<=', $this->to))
            ->orderByDesc('sale_date')
            ->orderByDesc('id')
            ->get();

        return view('livewire.sales.index', [
            'sales' => $sales,
        ]);
    }
}
