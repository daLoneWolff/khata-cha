<?php

namespace App\Livewire\Products;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Create extends Component
{
    public function render()
    {
        return view('livewire.products.create');
    }
}