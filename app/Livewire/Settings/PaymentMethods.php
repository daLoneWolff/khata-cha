<?php

namespace App\Livewire\Settings;

use App\Livewire\Settings\Concerns\ManagesLabels;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PaymentMethods extends Component
{
    use ManagesLabels;

    protected function labels(): HasMany
    {
        return auth()->user()->shop->paymentMethods();
    }

    public function render()
    {
        return view('livewire.settings.payment-methods', [
            'records' => auth()->user()->shop->paymentMethods()->orderBy('name')->get(),
        ]);
    }
}
