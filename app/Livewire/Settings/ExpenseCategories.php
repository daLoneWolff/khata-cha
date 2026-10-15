<?php

namespace App\Livewire\Settings;

use App\Livewire\Settings\Concerns\ManagesLabels;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ExpenseCategories extends Component
{
    use ManagesLabels;

    protected function labels(): HasMany
    {
        return auth()->user()->shop->expenseCategories();
    }

    public function render()
    {
        return view('livewire.settings.expense-categories', [
            'records' => auth()->user()->shop->expenseCategories()->orderBy('name')->get(),
        ]);
    }
}
