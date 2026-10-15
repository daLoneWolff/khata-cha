<?php

namespace App\Livewire\Payments;

use App\Support\Money;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class In extends Component
{
    public function render()
    {
        $shop = auth()->user()->shop;
        $today = today()->toDateString();

        $payments = $shop->customerPayments()
            ->with(['customer', 'allocations.sale'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->get();

        $receivedThisMonth = (string) $shop->customerPayments()
            ->whereYear('payment_date', today()->year)
            ->whereMonth('payment_date', today()->month)
            ->sum('amount');

        $outstandingSales = $shop->sales()
            ->with('customerPaymentAllocations')
            ->where('outstanding_amount', '>', 0)
            ->orderBy('due_date')
            ->orderBy('id')
            ->get()
            ->filter(fn ($sale) => Money::cmp($sale->currentOutstanding(), '0') > 0)
            ->values();

        $due = $outstandingSales->filter(fn ($sale) => $sale->due_date && $sale->due_date->toDateString() >= $today)->values();
        $overdue = $outstandingSales->filter(fn ($sale) => $sale->due_date && $sale->due_date->toDateString() < $today)->values();

        $sum = fn ($sales) => $sales->reduce(
            fn ($carry, $sale) => Money::add($carry, $sale->currentOutstanding()),
            '0.00'
        );

        return view('livewire.payments.in', [
            'payments' => $payments,
            'dueSales' => $due,
            'overdueSales' => $overdue,
            'receivedThisMonth' => Money::round($receivedThisMonth),
            'totalDue' => $sum($due),
            'totalOverdue' => $sum($overdue),
        ]);
    }
}
