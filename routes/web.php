<?php

use App\Http\Controllers\AccountingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChartAccountController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\TaxWithholdingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PriceListController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\SalesRouteController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,purchases')->group(function (): void {
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('price-lists', PriceListController::class);
        Route::post('price-lists/{price_list}/items', [PriceListController::class, 'syncItem'])->name('price-lists.items.sync');
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('customers', CustomerController::class);
        Route::resource('sellers', SellerController::class);
        Route::resource('sales-routes', SalesRouteController::class);
        Route::post('sales-routes/{sales_route}/customers', [SalesRouteController::class, 'attachCustomers'])->name('sales-routes.customers');
    });

    Route::middleware('role:admin,seller')->group(function (): void {
        Route::resource('orders', OrderController::class)->except(['edit', 'update']);
        Route::post('orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::resource('customer-payments', CustomerPaymentController::class)->only(['index', 'create', 'store', 'show']);
    });

    Route::middleware('role:admin,purchases')->group(function (): void {
        Route::resource('suppliers', SupplierController::class);
        Route::resource('purchase-orders', PurchaseOrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::post('purchase-orders/{purchase_order}/invoice', [PurchaseOrderController::class, 'registerInvoice'])->name('purchase-orders.invoice');
        Route::get('purchase-orders/{purchase_order}/receive', [GoodsReceiptController::class, 'create'])->name('goods-receipts.create');
        Route::post('purchase-orders/{purchase_order}/receive', [GoodsReceiptController::class, 'store'])->name('goods-receipts.store');
        Route::resource('supplier-payments', SupplierPaymentController::class)->only(['index', 'create', 'store', 'show']);
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::get('stock/movements', [StockMovementController::class, 'index'])->name('stock.movements');
        Route::get('stock/low-stock', [StockMovementController::class, 'lowStock'])->name('stock.low-stock');
        Route::get('accounting', [AccountingController::class, 'index'])->name('accounting.index');
        Route::get('accounting/cash-flow', [AccountingController::class, 'cashFlow'])->name('accounting.cash-flow');
        Route::get('accounting/balance', [AccountingController::class, 'balance'])->name('accounting.balance');
        Route::get('accounting/profit-loss', [AccountingController::class, 'profitLoss'])->name('accounting.profit-loss');
        Route::get('accounting/iva-ventas', [AccountingController::class, 'ivaVentas'])->name('accounting.iva-ventas');
        Route::get('accounting/iva-compras', [AccountingController::class, 'ivaCompras'])->name('accounting.iva-compras');

        Route::resource('accounting/chart-accounts', ChartAccountController::class)
            ->names('accounting.chart-accounts');

        Route::resource('accounting/journal', JournalEntryController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->names('accounting.journal');
        Route::patch('accounting/journal/{journalEntry}/cancel', [JournalEntryController::class, 'cancel'])
            ->name('accounting.journal.cancel');

        Route::resource('accounting/tax-withholdings', TaxWithholdingController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy'])
            ->names('accounting.tax-withholdings');

        Route::resource('expenses', ExpenseController::class);
    });

    Route::middleware('role:seller')->prefix('seller')->name('seller.')->group(function (): void {
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/today-route', [SellerDashboardController::class, 'todayRoute'])->name('today-route');
        Route::post('/route-visit', [SellerDashboardController::class, 'recordVisit'])->name('route-visit');
    });
});

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
