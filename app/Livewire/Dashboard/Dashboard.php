<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public $stats = [
        'today_sales' => 18500,
        'receivables' => 42000,
        'payables' => 27500,
        'today_expenses' => 3200,
        'today_purchases' => 8500,
    ];

    public $needsAttention = [
        'low_stock' => 2,
        'out_of_stock' => 1,
        'customer_due' => 3,
        'customer_overdue' => 1,
        'supplier_due' => 1,
        'supplier_overdue' => 1,
    ];

    public $recentTransactions = [
        ['type' => 'Sale', 'ref' => 'SALE-004', 'customer' => 'Anita Gurung', 'amount' => 3200, 'time' => '14:30', 'status' => 'Unpaid'],
        ['type' => 'Purchase', 'ref' => 'PUR-002', 'supplier' => 'ABC Distributors', 'amount' => 30000, 'time' => '11:15', 'status' => 'Partially Paid'],
        ['type' => 'Customer Payment', 'ref' => 'PAY-001', 'customer' => 'Ramesh Thapa', 'amount' => 2000, 'time' => '10:45', 'status' => 'Completed'],
        ['type' => 'Expense', 'ref' => 'EXP-005', 'category' => 'Internet/Phone', 'amount' => 1500, 'time' => '09:20', 'status' => 'Paid'],
        ['type' => 'Stock Addition', 'ref' => 'STK-001', 'product' => 'Basmati Rice 25kg', 'amount' => 0, 'time' => '08:00', 'status' => '+20 BAG'],
        ['type' => 'Sale', 'ref' => 'SALE-003', 'customer' => 'Ramesh Thapa', 'amount' => 12000, 'time' => '16:45', 'status' => 'Partially Paid'],
        ['type' => 'Sale', 'ref' => 'SALE-002', 'customer' => 'Sita Devi', 'amount' => 8500, 'time' => '12:30', 'status' => 'Unpaid'],
    ];

    public $quickActions = [
        ['label' => 'New Sale', 'route' => 'sales.create', 'icon' => 'M12 4v16m8-8H4', 'color' => 'bg-primary'],
        ['label' => 'New Purchase', 'route' => 'purchases.create', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'color' => 'bg-blue-600'],
        ['label' => 'Add Expense', 'route' => 'expenses.create', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'bg-amber-600'],
        ['label' => 'Record Payment', 'route' => 'customers.payment', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'bg-green-600', 'split' => true],
    ];

    public function render()
    {
        return view('livewire.dashboard.dashboard');
    }
}