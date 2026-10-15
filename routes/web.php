<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard\Dashboard;
use App\Livewire\Assistant\Index as Assistant;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Layout\AppLayout;
use App\Livewire\Logs\Index as Logs;
use App\Livewire\Profile\Show as Profile;
use App\Livewire\Sales\Index as SalesList;
use App\Livewire\Sales\Create as NewSale;
use App\Livewire\Sales\Show as SaleDetail;
use App\Livewire\Purchases\Index as PurchasesList;
use App\Livewire\Purchases\Create as NewPurchase;
use App\Livewire\Purchases\Show as PurchaseDetail;
use App\Livewire\Products\Index as ProductsList;
use App\Livewire\Products\Create as NewProduct;
use App\Livewire\Products\Show as ProductDetail;
use App\Livewire\Products\AddStock as ProductAddStock;
use App\Livewire\Products\Edit as ProductEdit;
use App\Livewire\Customers\Index as CustomersList;
use App\Livewire\Customers\Create as NewCustomer;
use App\Livewire\Customers\Show as CustomerDetail;
use App\Livewire\Customers\RecordPayment as CustomerPayment;
use App\Livewire\Customers\Edit as CustomerEdit;
use App\Livewire\Suppliers\Index as SuppliersList;
use App\Livewire\Suppliers\Create as NewSupplier;
use App\Livewire\Suppliers\Show as SupplierDetail;
use App\Livewire\Suppliers\RecordPayment as SupplierPayment;
use App\Livewire\Suppliers\Edit as SupplierEdit;
use App\Livewire\Expenses\Index as ExpensesList;
use App\Livewire\Expenses\Create as NewExpense;
use App\Livewire\Expenses\Show as ExpenseDetail;
use App\Livewire\Notifications\Index as NotificationsIndex;
use App\Livewire\Sales\Returns\Index as SalesReturnList;
use App\Livewire\Sales\Returns\Create as NewSalesReturn;
use App\Livewire\Sales\Returns\Show as SalesReturnDetail;
use App\Livewire\Purchases\Returns\Index as PurchaseReturnList;
use App\Livewire\Purchases\Returns\Create as NewPurchaseReturn;
use App\Livewire\Purchases\Returns\Show as PurchaseReturnDetail;
use App\Livewire\Payments\In as PaymentIn;
use App\Livewire\Payments\Out as PaymentOut;
use App\Livewire\Reports\SalesReport;
use App\Livewire\Reports\PurchasesReport;
use App\Livewire\Reports\ExpensesReport;
use App\Livewire\Reports\ReceivablesReport;
use App\Livewire\Reports\PayablesReport;
use App\Livewire\Reports\StockReport;
use App\Livewire\Settings\ShopSettings;
use App\Livewire\Settings\Categories;
use App\Livewire\Settings\Units;
use App\Livewire\Settings\ExpenseCategories;
use App\Livewire\Settings\PaymentMethods;

Route::get('/', fn() => redirect()->route('dashboard'));

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

Route::middleware(['auth'])->group(function () {

Route::get('/dashboard', Dashboard::class)->name('dashboard');

Route::get('/assistant', Assistant::class)->name('assistant');

Route::prefix('sales')->name('sales.')->group(function () {
    Route::get('/', SalesList::class)->name('index');
    Route::get('/create', NewSale::class)->name('create');
    Route::get('/returns', SalesReturnList::class)->name('returns.index');
    Route::get('/returns/create', NewSalesReturn::class)->name('returns.create');
    Route::get('/returns/{id}', SalesReturnDetail::class)->name('returns.show');
    Route::get('/{id}', SaleDetail::class)->name('show');
});

Route::prefix('purchases')->name('purchases.')->group(function () {
    Route::get('/', PurchasesList::class)->name('index');
    Route::get('/create', NewPurchase::class)->name('create');
    Route::get('/returns', PurchaseReturnList::class)->name('returns.index');
    Route::get('/returns/create', NewPurchaseReturn::class)->name('returns.create');
    Route::get('/returns/{id}', PurchaseReturnDetail::class)->name('returns.show');
    Route::get('/{id}', PurchaseDetail::class)->name('show');
});

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', ProductsList::class)->name('index');
    Route::get('/create', NewProduct::class)->name('create');
    Route::get('/{id}', ProductDetail::class)->name('show');
    Route::get('/{id}/add-stock', ProductAddStock::class)->name('add-stock');
    Route::get('/{id}/edit', ProductEdit::class)->name('edit');
});

Route::prefix('customers')->name('customers.')->group(function () {
    Route::get('/', CustomersList::class)->name('index');
    Route::get('/create', NewCustomer::class)->name('create');
    Route::get('/{id}', CustomerDetail::class)->name('show');
    Route::get('/{id}/payment', CustomerPayment::class)->name('payment');
    Route::get('/{id}/edit', CustomerEdit::class)->name('edit');
});

Route::prefix('suppliers')->name('suppliers.')->group(function () {
    Route::get('/', SuppliersList::class)->name('index');
    Route::get('/create', NewSupplier::class)->name('create');
    Route::get('/{id}', SupplierDetail::class)->name('show');
    Route::get('/{id}/edit', SupplierEdit::class)->name('edit');
    Route::get('/{id}/payment', SupplierPayment::class)->name('payment');
});

Route::prefix('expenses')->name('expenses.')->group(function () {
    Route::get('/', ExpensesList::class)->name('index');
    Route::get('/create', NewExpense::class)->name('create');
    Route::get('/{id}', ExpenseDetail::class)->name('show');
});

Route::get('/notifications', NotificationsIndex::class)->name('notifications');

Route::get('/logs', Logs::class)->name('logs');

Route::get('/profile', Profile::class)->name('profile');

Route::get('/payments-in', PaymentIn::class)->name('payments.in');
Route::get('/payments-out', PaymentOut::class)->name('payments.out');

Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/sales', SalesReport::class)->name('sales');
    Route::get('/purchases', PurchasesReport::class)->name('purchases');
    Route::get('/expenses', ExpensesReport::class)->name('expenses');
    Route::get('/receivables', ReceivablesReport::class)->name('receivables');
    Route::get('/payables', PayablesReport::class)->name('payables');
    Route::get('/stock', StockReport::class)->name('stock');
});

Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/shop', ShopSettings::class)->name('shop');
    Route::get('/categories', Categories::class)->name('categories');
    Route::get('/units', Units::class)->name('units');
    Route::get('/expense-categories', ExpenseCategories::class)->name('expense-categories');
    Route::get('/payment-methods', PaymentMethods::class)->name('payment-methods');
});

Route::get('/test-layout', AppLayout::class);

});
