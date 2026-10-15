<?php

namespace App\Livewire\Dashboard;

use App\Support\Money;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        $shop = $user->shop;
        $today = today()->toDateString();

        $todaySales = (string) $shop->sales()->whereDate('sale_date', $today)->sum('total');
        $todaySales = Money::sub($todaySales, (string) $shop->saleReturns()->whereDate('return_date', $today)->sum('total'));
        $todayExpenses = (string) $shop->expenses()->whereDate('expense_date', $today)->sum('amount');

        $received = (string) \App\Models\SalePayment::whereIn('sale_id', $shop->sales()->select('id'))->sum('amount');
        $received = Money::add($received, (string) $shop->customerPayments()->sum('amount'));
        $received = Money::add($received, (string) $shop->purchaseRefunds()->sum('amount'));
        $paidOut = (string) \App\Models\PurchasePayment::whereIn('purchase_id', $shop->purchases()->select('id'))->sum('amount');
        $paidOut = Money::add($paidOut, (string) $shop->supplierPayments()->sum('amount'));
        $paidOut = Money::add($paidOut, (string) $shop->saleRefunds()->sum('amount'));
        $paidOut = Money::add($paidOut, (string) $shop->expenses()->sum('amount'));
        $balance = Money::sub($received, $paidOut);

        $sales = $shop->sales()->with('customerPaymentAllocations')->where('outstanding_amount', '>', 0)->get();
        $receivables = '0.00';
        $customerDue = 0;
        $customerOverdue = 0;
        foreach ($sales as $sale) {
            $current = $sale->currentOutstanding();
            if (Money::cmp($current, '0') <= 0) {
                continue;
            }
            $receivables = Money::add($receivables, $current);
            if ($sale->due_date && $sale->due_date->toDateString() < $today) {
                $customerOverdue++;
            } else {
                $customerDue++;
            }
        }

        $purchases = $shop->purchases()->with('supplierPaymentAllocations')->where('outstanding_amount', '>', 0)->get();
        $payables = '0.00';
        $supplierDue = 0;
        $supplierOverdue = 0;
        foreach ($purchases as $purchase) {
            $current = $purchase->currentOutstanding();
            if (Money::cmp($current, '0') <= 0) {
                continue;
            }
            $payables = Money::add($payables, $current);
            if ($purchase->due_date && $purchase->due_date->toDateString() < $today) {
                $supplierOverdue++;
            } else {
                $supplierDue++;
            }
        }

        $products = $shop->products()->get();
        $lowStock = 0;
        $outOfStock = 0;
        foreach ($products as $product) {
            $status = $product->stockStatus();
            if ($status === 'out_of_stock') {
                $outOfStock++;
            } elseif ($status === 'low_stock') {
                $lowStock++;
            }
        }

        return view('livewire.dashboard.dashboard', [
            'chart' => $this->chartSeries($shop),
            'userName' => $user->name,
            'shopName' => $shop->name,
            'todayLabel' => today()->format('l, j F Y'),
            'stats' => [
                'today_sales' => $todaySales,
                'receivables' => $receivables,
                'payables' => $payables,
                'today_expenses' => $todayExpenses,
                'balance' => $balance,
            ],
            'needsAttention' => [
                'low_stock' => $lowStock,
                'out_of_stock' => $outOfStock,
                'customer_due' => $customerDue,
                'customer_overdue' => $customerOverdue,
                'supplier_due' => $supplierDue,
                'supplier_overdue' => $supplierOverdue,
            ],
            'recentTransactions' => $this->recentTransactions($shop),
        ]);
    }

    private function chartSeries($shop): array
    {
        $since = today()->subDays(29)->toDateString();
        $saleIds = $shop->sales()->select('id');
        $purchaseIds = $shop->purchases()->select('id');

        // Revenue: cash received (sale payments + customer payments) minus refunds handed back.
        $inByDay = [];
        foreach (\App\Models\SalePayment::whereIn('sale_id', $saleIds)->selectRaw('payment_date as day, SUM(amount) as total')->where('payment_date', '>=', $since)->groupBy('payment_date')->pluck('total', 'day') as $day => $amount) {
            $inByDay[substr((string) $day, 0, 10)] = (float) $amount;
        }
        foreach ($shop->customerPayments()->selectRaw('payment_date as day, SUM(amount) as total')->where('payment_date', '>=', $since)->groupBy('payment_date')->pluck('total', 'day') as $day => $amount) {
            $day = substr((string) $day, 0, 10);
            $inByDay[$day] = ((float) ($inByDay[$day] ?? 0)) + (float) $amount;
        }
        foreach ($shop->saleRefunds()->selectRaw('refund_date as day, SUM(amount) as total')->where('refund_date', '>=', $since)->groupBy('refund_date')->pluck('total', 'day') as $day => $amount) {
            $day = substr((string) $day, 0, 10);
            $inByDay[$day] = ((float) ($inByDay[$day] ?? 0)) - (float) $amount;
        }

        // Cost: stock payments + expenses, minus money received back from suppliers.
        $outByDay = [];
        foreach (\App\Models\PurchasePayment::whereIn('purchase_id', $purchaseIds)->selectRaw('payment_date as day, SUM(amount) as total')->where('payment_date', '>=', $since)->groupBy('payment_date')->pluck('total', 'day') as $day => $amount) {
            $outByDay[substr((string) $day, 0, 10)] = (float) $amount;
        }
        foreach ($shop->supplierPayments()->selectRaw('payment_date as day, SUM(amount) as total')->where('payment_date', '>=', $since)->groupBy('payment_date')->pluck('total', 'day') as $day => $amount) {
            $day = substr((string) $day, 0, 10);
            $outByDay[$day] = ((float) ($outByDay[$day] ?? 0)) + (float) $amount;
        }
        foreach ($shop->expenses()->selectRaw('expense_date as day, SUM(amount) as total')->where('expense_date', '>=', $since)->groupBy('expense_date')->pluck('total', 'day') as $day => $amount) {
            $day = substr((string) $day, 0, 10);
            $outByDay[$day] = ((float) ($outByDay[$day] ?? 0)) + (float) $amount;
        }
        foreach ($shop->purchaseRefunds()->selectRaw('refund_date as day, SUM(amount) as total')->where('refund_date', '>=', $since)->groupBy('refund_date')->pluck('total', 'day') as $day => $amount) {
            $day = substr((string) $day, 0, 10);
            $outByDay[$day] = ((float) ($outByDay[$day] ?? 0)) - (float) $amount;
        }

        $labels = [];
        $earn = [];
        $cost = [];
        for ($i = 29; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $key = $day->toDateString();
            $labels[] = $day->format('j M');
            $earn[] = (float) ($inByDay[$key] ?? 0);
            $cost[] = (float) ($outByDay[$key] ?? 0);
        }

        return ['labels' => $labels, 'earn' => $earn, 'cost' => $cost];
    }

    private function recentTransactions($shop): array
    {
        $items = [];

        foreach ($shop->sales()->with('customer')->orderByDesc('sale_date')->orderByDesc('id')->limit(4)->get() as $sale) {
            $items[] = [
                'type' => 'Sale',
                'ref' => $sale->reference,
                'amount' => (string) $sale->total,
                'time' => $sale->sale_date->format('H:i'),
                'sort' => $sale->sale_date->toDateString().' '.$sale->id,
                'url' => route('sales.show', ['id' => $sale->id]),
            ];
        }

        foreach ($shop->purchases()->with('supplier')->orderByDesc('purchase_date')->orderByDesc('id')->limit(4)->get() as $purchase) {
            $items[] = [
                'type' => 'Purchase',
                'ref' => $purchase->reference,
                'amount' => (string) $purchase->total,
                'time' => $purchase->purchase_date->format('H:i'),
                'sort' => $purchase->purchase_date->toDateString().' '.$purchase->id,
                'url' => route('purchases.show', ['id' => $purchase->id]),
            ];
        }

        foreach ($shop->customerPayments()->with('customer')->orderByDesc('payment_date')->orderByDesc('id')->limit(3)->get() as $payment) {
            $items[] = [
                'type' => 'Customer Payment',
                'ref' => $payment->reference,
                'amount' => (string) $payment->amount,
                'time' => $payment->payment_date->format('H:i'),
                'sort' => $payment->payment_date->toDateString().' '.$payment->id,
                'url' => route('payments.in'),
            ];
        }

        foreach ($shop->supplierPayments()->with('supplier')->orderByDesc('payment_date')->orderByDesc('id')->limit(3)->get() as $payment) {
            $items[] = [
                'type' => 'Supplier Payment',
                'ref' => $payment->reference,
                'amount' => (string) $payment->amount,
                'time' => $payment->payment_date->format('H:i'),
                'sort' => $payment->payment_date->toDateString().' '.$payment->id,
                'url' => route('payments.out'),
            ];
        }

        foreach ($shop->expenses()->orderByDesc('expense_date')->orderByDesc('id')->limit(3)->get() as $expense) {
            $items[] = [
                'type' => 'Expense',
                'ref' => $expense->expense_category_name_snapshot,
                'amount' => (string) $expense->amount,
                'time' => $expense->expense_date->format('H:i'),
                'sort' => $expense->expense_date->toDateString().' '.$expense->id,
                'url' => route('expenses.show', ['id' => $expense->id]),
            ];
        }

        foreach ($shop->stockMovements()->with('product')->where('movement_type', 'ADDITION')->orderByDesc('movement_date')->orderByDesc('id')->limit(2)->get() as $movement) {
            $items[] = [
                'type' => 'Stock Addition',
                'ref' => $movement->product->name,
                'amount' => '0',
                'time' => $movement->movement_date->format('H:i'),
                'sort' => $movement->movement_date->toDateString().' '.$movement->id,
                'url' => route('products.show', ['id' => $movement->product_id]),
            ];
        }

        usort($items, fn ($a, $b) => strcmp($b['sort'], $a['sort']));

        return array_slice($items, 0, 10);
    }
}
