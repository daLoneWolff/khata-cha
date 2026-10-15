<?php

namespace App\Support;

use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

/**
 * Keeps in-app notifications in sync with current shop conditions.
 * Idempotent: one unread notification per condition key, auto-resolved
 * when the condition clears.
 */
class NotificationService
{
    public static function syncFor(User $user): void
    {
        $shop = $user->shop;
        if (! $shop) {
            return;
        }

        $today = today()->toDateString();
        $active = [];

        foreach ($shop->products()->get() as $product) {
            $status = $product->stockStatus();
            if ($status === 'out_of_stock') {
                $active["out:product:{$product->id}"] = [
                    'category' => 'OUT_OF_STOCK',
                    'title' => $product->name,
                    'description' => 'Product is completely out of stock',
                    'url' => route('products.show', ['id' => $product->id]),
                ];
            } elseif ($status === 'low_stock') {
                $active["low:product:{$product->id}"] = [
                    'category' => 'LOW_STOCK',
                    'title' => $product->name,
                    'description' => 'Current stock: '.\App\Support\Quantity::trim($product->current_stock).' '.$product->primaryUnit->name.' (Threshold: '.\App\Support\Quantity::trim($product->low_stock_threshold).' '.$product->primaryUnit->name.')',
                    'url' => route('products.show', ['id' => $product->id]),
                ];
            }
        }

        foreach ($shop->sales()->with(['customer', 'customerPaymentAllocations'])->where('outstanding_amount', '>', 0)->get() as $sale) {
            if (Money::cmp($sale->currentOutstanding(), '0') <= 0 || ! $sale->due_date) {
                continue;
            }
            $dueDate = $sale->due_date->toDateString();
            if ($dueDate < $today) {
                $key = "cod:sale:{$sale->id}";
                $category = 'CUSTOMER_OVERDUE';
                $description = 'Outstanding NPR '.number_format($sale->currentOutstanding(), 2)." overdue since {$dueDate}";
            } elseif ($dueDate === $today) {
                $key = "cdt:sale:{$sale->id}";
                $category = 'CUSTOMER_DUE_TODAY';
                $description = 'NPR '.number_format($sale->currentOutstanding(), 2).' due today';
            } else {
                $key = "cd:sale:{$sale->id}";
                $category = 'CUSTOMER_DUE';
                $description = 'Outstanding NPR '.number_format($sale->currentOutstanding(), 2)." due on {$dueDate}";
            }
            $active[$key] = [
                'category' => $category,
                'title' => $sale->customer->name,
                'description' => $description,
                'url' => route('sales.show', ['id' => $sale->id]),
            ];
        }

        foreach ($shop->purchases()->with(['supplier', 'supplierPaymentAllocations'])->where('outstanding_amount', '>', 0)->get() as $purchase) {
            if (Money::cmp($purchase->currentOutstanding(), '0') <= 0 || ! $purchase->due_date) {
                continue;
            }
            $dueDate = $purchase->due_date->toDateString();
            if ($dueDate < $today) {
                $key = "pod:purchase:{$purchase->id}";
                $category = 'SUPPLIER_OVERDUE';
                $description = 'NPR '.number_format($purchase->currentOutstanding(), 2)." overdue since {$dueDate}";
            } elseif ($dueDate === $today) {
                $key = "pdt:purchase:{$purchase->id}";
                $category = 'SUPPLIER_DUE_TODAY';
                $description = 'NPR '.number_format($purchase->currentOutstanding(), 2).' due today';
            } else {
                $key = "pd:purchase:{$purchase->id}";
                $category = 'SUPPLIER_DUE';
                $description = 'NPR '.number_format($purchase->currentOutstanding(), 2)." due on {$dueDate}";
            }
            $active[$key] = [
                'category' => $category,
                'title' => $purchase->supplier->name,
                'description' => $description,
                'url' => route('purchases.show', ['id' => $purchase->id]),
            ];
        }

        DB::transaction(function () use ($user, $active) {
            $all = $user->notifications()->get();
            $existingKeys = [];
            foreach ($all as $notification) {
                $existingKeys[] = $notification->data['key'] ?? null;
            }

            foreach ($active as $key => $payload) {
                if (in_array($key, $existingKeys, true)) {
                    continue;
                }
                $payload['key'] = $key;
                $user->notifications()->create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => 'App\\Notifications\\ShopAlert',
                    'data' => $payload,
                ]);
            }

            // Resolved conditions are deleted entirely, so a returning
            // condition fires a fresh alert instead of staying silent.
            $activeKeys = array_keys($active);
            foreach ($all as $notification) {
                if (! in_array($notification->data['key'] ?? null, $activeKeys, true)) {
                    $notification->delete();
                }
            }
        });
    }
}
