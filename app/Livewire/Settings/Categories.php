<?php

namespace App\Livewire\Settings;

use App\Livewire\Settings\Concerns\ManagesLabels;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Categories extends Component
{
    use ManagesLabels;

    protected function labels(): HasMany
    {
        return auth()->user()->shop->categories();
    }

    protected function usageCount($record): int
    {
        return $record->products()->count();
    }

    public function render()
    {
        $records = auth()->user()->shop->categories()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('livewire.settings.categories', [
            'records' => $records,
        ]);
    }
}
