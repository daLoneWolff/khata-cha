<?php

namespace App\Livewire\Payments;

use App\Support\Money;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Out extends Component
{
    public function render()
    {
        $shop = auth()->user()->shop;
        $today = today()->toDateString();

        $payments = $shop->supplierPayments()
            ->with(['supplier', 'allocations.purchase'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->get();

        $paidThisMonth = (string) $shop->supplierPayments()
            ->whereYear('payment_date', today()->year)
            ->whereMonth('payment_date', today()->month)
            ->sum('amount');

        $outstandingPurchases = $shop->purchases()
            ->with('supplierPaymentAllocations')
            ->where('outstanding_amount', '>', 0)
            ->orderBy('due_date')
            ->orderBy('id')
            ->get()
            ->filter(fn ($purchase) => Money::cmp($purchase->currentOutstanding(), '0') > 0)
            ->values();

        $due = $outstandingPurchases->filter(fn ($purchase) => $purchase->due_date && $purchase->due_date->toDateString() >= $today)->values();
        $overdue = $outstandingPurchases->filter(fn ($purchase) => $purchase->due_date && $purchase->due_date->toDateString() < $today)->values();

        $sum = fn ($purchases) => $purchases->reduce(
            fn ($carry, $purchase) => Money::add($carry, $purchase->currentOutstanding()),
            '0.00'
        );

        return view('livewire.payments.out', [
            'payments' => $payments,
            'duePurchases' => $due,
            'overduePurchases' => $overdue,
            'paidThisMonth' => Money::round($paidThisMonth),
            'totalDue' => $sum($due),
            'totalOverdue' => $sum($overdue),
        ]);
    }
}
