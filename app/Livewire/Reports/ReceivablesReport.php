<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ReceivablesReport extends Component
{
    public function render()
    {
        return view('livewire.reports.receivables-report');
    }
}