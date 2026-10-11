<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Show extends Component
{
    public $sale = [];

    public function mount($id = null)
    {
        $sales = [
            'SALE-001' => ['ref' => 'SALE-001', 'status' => 'Partially Paid', 'badge' => 'badge-warning', 'total' => 'NPR 8,000.00', 'paid' => 'NPR 3,000.00', 'outstanding' => 'NPR 5,000.00', 'outstandingValue' => 5000, 'customerId' => 1],
            'SALE-002' => ['ref' => 'SALE-002', 'status' => 'Unpaid', 'badge' => 'badge-danger', 'total' => 'NPR 8,500.00', 'paid' => 'NPR 0.00', 'outstanding' => 'NPR 8,500.00', 'outstandingValue' => 8500, 'customerId' => 2],
            'SALE-003' => ['ref' => 'SALE-003', 'status' => 'Partially Paid', 'badge' => 'badge-warning', 'total' => 'NPR 12,000.00', 'paid' => 'NPR 2,000.00', 'outstanding' => 'NPR 10,000.00', 'outstandingValue' => 10000, 'customerId' => 1],
            'SALE-004' => ['ref' => 'SALE-004', 'status' => 'Unpaid', 'badge' => 'badge-danger', 'total' => 'NPR 3,200.00', 'paid' => 'NPR 0.00', 'outstanding' => 'NPR 3,200.00', 'outstandingValue' => 3200, 'customerId' => 4],
            'SALE-005' => ['ref' => 'SALE-005', 'status' => 'Paid', 'badge' => 'badge-success', 'total' => 'NPR 4,500.00', 'paid' => 'NPR 4,500.00', 'outstanding' => 'NPR 0.00', 'outstandingValue' => 0],
        ];

        $this->sale = $sales[$id] ?? $sales['SALE-001'];
    }

    public function render()
    {
        return view('livewire.sales.show');
    }
}