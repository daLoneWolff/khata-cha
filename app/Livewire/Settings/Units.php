<?php

namespace App\Livewire\Settings;

use App\Livewire\Settings\Concerns\ManagesLabels;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Units extends Component
{
    use ManagesLabels;

    protected function labels(): HasMany
    {
        return auth()->user()->shop->units();
    }

    protected function usageCount($record): int
    {
        return $record->primaryProducts()->count() + $record->secondaryProducts()->count();
    }

    public function render()
    {
        $records = auth()->user()->shop->units()
            ->withCount(['primaryProducts', 'secondaryProducts'])
            ->orderBy('name')
            ->get();

        return view('livewire.settings.units', [
            'records' => $records,
        ]);
    }
}
