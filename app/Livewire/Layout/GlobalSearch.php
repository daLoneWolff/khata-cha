<?php

namespace App\Livewire\Layout;

use Livewire\Component;

class GlobalSearch extends Component
{
    public string $searchQuery = '';

    public bool $searchOpen = false;

    public array $searchResults = [];

    public function clearSearch()
    {
        $this->searchQuery = '';
        $this->searchResults = [];
        $this->searchOpen = false;
    }

    public function groupedResults(): array
    {
        $groups = [];
        foreach ($this->searchResults ?: [] as $item) {
            $groups[$item['type']][] = $item;
        }
        $ordered = [];
        foreach (['Product', 'Customer', 'Supplier'] as $type) {
            if (! empty($groups[$type])) {
                $ordered[] = ['type' => $type, 'items' => $groups[$type]];
            }
        }

        return $ordered;
    }

    public function updatedSearchQuery($value)
    {
        if (strlen($value) < 2) {
            $this->searchResults = [];
            $this->searchOpen = false;
            return;
        }

        $this->searchOpen = true;

        $shop = auth()->user()?->shop;
        if (! $shop) {
            $this->searchResults = [];
            return;
        }

        $term = strtolower($value);
        $like = "%{$term}%";

        $products = $shop->products()
            ->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(item_code) LIKE ?', [$like]);
            })
            ->orderBy('name')
            ->limit(4)
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'sub' => $p->item_code,
                'type' => 'Product',
                'url' => route('products.show', ['id' => $p->id]),
            ]);

        $customers = $shop->customers()
            ->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(phone) LIKE ?', [$like]);
            })
            ->orderBy('name')
            ->limit(3)
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'sub' => $c->phone,
                'type' => 'Customer',
                'url' => route('customers.show', ['id' => $c->id]),
            ]);

        $suppliers = $shop->suppliers()
            ->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(phone) LIKE ?', [$like]);
            })
            ->orderBy('name')
            ->limit(3)
            ->get()
            ->map(fn ($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'sub' => $s->phone,
                'type' => 'Supplier',
                'url' => route('suppliers.show', ['id' => $s->id]),
            ]);

        $this->searchResults = $products->concat($customers)->concat($suppliers)
            ->take(10)
            ->values()
            ->toArray();
    }

    public function render()
    {
        return view('livewire.layout.global-search');
    }
}
