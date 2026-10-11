<?php

namespace App\Livewire\Layout;

use Livewire\Component;

class AppLayout extends Component
{
    public $sidebarOpen = true;
    public $activeRoute = 'dashboard';
    public $searchQuery = '';
    public $searchOpen = false;
    public $searchResults = [];
    public $notifications = [];
    public $unreadCount = 0;
    public $showNotificationDropdown = false;
    public $showUserDropdown = false;

    protected $listeners = ['open-global-search' => 'openGlobalSearch'];

    public function mount()
    {
        $this->activeRoute = request()->route()?->getName() ?? 'dashboard';
        $this->loadDemoData();
    }

    public function loadDemoData()
    {
        $this->notifications = [
            ['id' => 1, 'type' => 'Low Stock', 'title' => 'Basmati Rice 25kg', 'description' => 'Current stock: 8 BAG (Threshold: 5 BAG)', 'time' => '09:30', 'read' => false, 'icon' => 'warning'],
            ['id' => 2, 'type' => 'Out of Stock', 'title' => 'Sunflower Oil 1L', 'description' => 'Product is completely out of stock', 'time' => '08:15', 'read' => false, 'icon' => 'danger'],
            ['id' => 3, 'type' => 'Customer Overdue', 'title' => 'Ramesh Thapa', 'description' => 'Outstanding NPR 15,000 overdue since 2026-10-05', 'time' => '10:00', 'read' => true, 'icon' => 'danger'],
            ['id' => 4, 'type' => 'Supplier Due', 'title' => 'ABC Distributors', 'description' => 'NPR 45,000 due on 2026-10-06', 'time' => '09:00', 'read' => false, 'icon' => 'warning'],
            ['id' => 5, 'type' => 'Customer Due', 'title' => 'Sita Devi', 'description' => 'NPR 8,500 due on 2026-10-07', 'time' => '11:30', 'read' => false, 'icon' => 'warning'],
        ];
        $this->unreadCount = collect($this->notifications)->where('read', false)->count();
    }

    public function toggleSidebar()
    {
        $this->sidebarOpen = !$this->sidebarOpen;
    }

    public function openGlobalSearch()
    {
        $this->searchOpen = true;
        $this->searchQuery = '';
        $this->searchResults = [];
    }

    public function closeGlobalSearch()
    {
        $this->searchOpen = false;
    }

    public function updatedSearchQuery($value)
    {
        if (strlen($value) < 2) {
            $this->searchResults = [];
            return;
        }

        $products = [
            ['id' => 1, 'name' => 'Wai Wai Noodles', 'code' => 'NOD-001', 'type' => 'Product'],
            ['id' => 2, 'name' => 'Basmati Rice 25kg', 'code' => 'RIC-001', 'type' => 'Product'],
            ['id' => 3, 'name' => 'Sunflower Oil 1L', 'code' => 'OIL-001', 'type' => 'Product'],
            ['id' => 4, 'name' => 'Britannia Biscuits', 'code' => 'BIS-001', 'type' => 'Product'],
            ['id' => 5, 'name' => 'Sugar 1kg', 'code' => 'SUG-001', 'type' => 'Product'],
            ['id' => 6, 'name' => 'Milk 500ml', 'code' => 'MIL-001', 'type' => 'Product'],
        ];

        $customers = [
            ['id' => 1, 'name' => 'Ramesh Thapa', 'phone' => '9841000001', 'type' => 'Customer'],
            ['id' => 2, 'name' => 'Sita Devi', 'phone' => '9841000002', 'type' => 'Customer'],
            ['id' => 3, 'name' => 'Hari Bahadur', 'phone' => '9841000003', 'type' => 'Customer'],
            ['id' => 4, 'name' => 'Anita Gurung', 'phone' => '9841000004', 'type' => 'Customer'],
        ];

        $suppliers = [
            ['id' => 1, 'name' => 'ABC Distributors', 'phone' => '9851000001', 'type' => 'Supplier'],
            ['id' => 2, 'name' => 'Sharma Wholesale', 'phone' => '9851000002', 'type' => 'Supplier'],
            ['id' => 3, 'name' => 'Everest Trading', 'phone' => '9851000003', 'type' => 'Supplier'],
        ];

        $all = array_merge($products, $customers, $suppliers);
        $this->searchResults = collect($all)
            ->filter(fn($item) => stripos($item['name'], $value) !== false || stripos($item['code'] ?? '', $value) !== false || stripos($item['phone'] ?? '', $value) !== false)
            ->take(10)
            ->values()
            ->toArray();
    }

    public function markNotificationRead($id)
    {
        foreach ($this->notifications as &$notification) {
            if ($notification['id'] == $id && !$notification['read']) {
                $notification['read'] = true;
                $this->unreadCount = max(0, $this->unreadCount - 1);
                break;
            }
        }
    }

    public function markAllNotificationsRead()
    {
        foreach ($this->notifications as &$notification) {
            $notification['read'] = true;
        }
        $this->unreadCount = 0;
    }

    public function render()
    {
        $navItems = [
            ['name' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ['name' => 'Sales', 'route' => 'sales.index', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'children' => [
                ['name' => 'Sales Overview', 'route' => 'sales.index'],
                ['name' => 'Sales Return', 'route' => 'sales.returns.index'],
                ['name' => 'Payment In', 'route' => 'payments.in'],
            ]],
            ['name' => 'Purchases', 'route' => 'purchases.index', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'children' => [
                ['name' => 'Purchase Overview', 'route' => 'purchases.index'],
                ['name' => 'Purchase Return', 'route' => 'purchases.returns.index'],
                ['name' => 'Payment Out', 'route' => 'payments.out'],
            ]],
            ['name' => 'Inventory', 'route' => 'products.index', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['name' => 'Customers', 'route' => 'customers.index', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
            ['name' => 'Suppliers', 'route' => 'suppliers.index', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            ['name' => 'Expenses', 'route' => 'expenses.index', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['name' => 'Reports', 'route' => 'reports.sales', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'children' => [
                ['name' => 'Sales', 'route' => 'reports.sales'],
                ['name' => 'Purchases', 'route' => 'reports.purchases'],
                ['name' => 'Expenses', 'route' => 'reports.expenses'],
                ['name' => 'Receivables', 'route' => 'reports.receivables'],
                ['name' => 'Payables', 'route' => 'reports.payables'],
                ['name' => 'Stock', 'route' => 'reports.stock'],
            ]],
            ['name' => 'Notifications', 'route' => 'notifications', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
            ['name' => 'AI Assistant', 'route' => 'assistant', 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
            ['name' => 'Settings', 'route' => 'settings.shop', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'children' => [
                ['name' => 'Shop', 'route' => 'settings.shop'],
                ['name' => 'Item Categories', 'route' => 'settings.categories'],
                ['name' => 'Units', 'route' => 'settings.units'],
                ['name' => 'Expense Categories', 'route' => 'settings.expense-categories'],
                ['name' => 'Payment Methods', 'route' => 'settings.payment-methods'],
            ]],
        ];

        return view('livewire.layout.app-layout', [
            'navItems' => $navItems,
        ]);
    }
}