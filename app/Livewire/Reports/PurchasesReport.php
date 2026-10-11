<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class PurchasesReport extends Component
{
    public function render()
    {
        return view('livewire.reports.purchases-report');
    }
}