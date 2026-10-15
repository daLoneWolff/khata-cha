<?php

namespace App\Livewire\Reports;

use App\Support\Money;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PayablesReport extends Component
{
    public function render()
    {
        $shop = auth()->user()->shop;
        $today = today()->toDateString();

        $suppliers = $shop->suppliers()
            ->with(['purchases.supplierPaymentAllocations'])
            ->orderBy('name')
            ->get();

        $rows = [];
        $totalOutstanding = '0.00';
        $totalDue = '0.00';
        $totalOverdue = '0.00';

        foreach ($suppliers as $supplier) {
            $outstanding = '0.00';
            $due = '0.00';
            $overdue = '0.00';

            foreach ($supplier->purchases as $purchase) {
                $current = $purchase->currentOutstanding();
                if (Money::cmp($current, '0') <= 0) {
                    continue;
                }
                $outstanding = Money::add($outstanding, $current);
                if ($purchase->due_date && $purchase->due_date->toDateString() < $today) {
                    $overdue = Money::add($overdue, $current);
                } else {
                    $due = Money::add($due, $current);
                }
            }

            if (Money::cmp($outstanding, '0') <= 0) {
                continue;
            }

            $rows[] = [
                'id' => $supplier->id,
                'name' => $supplier->name,
                'outstanding' => $outstanding,
                'due' => $due,
                'overdue' => $overdue,
            ];
            $totalOutstanding = Money::add($totalOutstanding, $outstanding);
            $totalDue = Money::add($totalDue, $due);
            $totalOverdue = Money::add($totalOverdue, $overdue);
        }

        return view('livewire.reports.payables-report', [
            'rows' => $rows,
            'totalOutstanding' => $totalOutstanding,
            'totalDue' => $totalDue,
            'totalOverdue' => $totalOverdue,
        ]);
    }
}
