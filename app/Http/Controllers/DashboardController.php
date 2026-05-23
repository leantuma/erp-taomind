<?php

namespace App\Http\Controllers;

use App\Models\AccountingEntry;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Enums\OrderStatus;
use App\Enums\PurchaseOrderStatus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $from = Carbon::now()->startOfMonth();
        $to = Carbon::now()->endOfDay();

        $salesTotal = (float) Order::query()
            ->where('status', '!=', OrderStatus::Anulado->value)
            ->whereBetween('created_at', [$from, $to])
            ->sum('total');

        $purchasesTotal = (float) PurchaseOrder::query()
            ->whereIn('status', [PurchaseOrderStatus::Partial->value, PurchaseOrderStatus::Received->value])
            ->whereBetween('created_at', [$from, $to])
            ->sum('total');

        $cogs = (float) (DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', '!=', OrderStatus::Anulado->value)
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('COALESCE(SUM(order_items.quantity * products.purchase_price), 0) as cogs')
            ->value('cogs') ?? 0);

        $grossMargin = $salesTotal - $cogs;

        $customerDebt = (float) Customer::query()->sum('balance');
        $supplierDebt = (float) Supplier::query()->sum('balance');

        $lowStock = Product::query()->active()->lowStock()->orderBy('name')->limit(10)->get();

        $outOfStockCount = (int) Product::query()->active()->where('stock', '<=', 0)->count();

        $belowMinimumCount = (int) Product::query()->active()
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        /** @var int Count of active products at or below minimum stock (includes out of stock). */
        $criticalStockCount = (int) Product::query()->active()->lowStock()->count();

        $suppliersWithBalance = Supplier::query()
            ->where('balance', '>', 0)
            ->orderByDesc('balance')
            ->limit(8)
            ->get();

        $topProducts = OrderItem::query()
            ->select('product_id', DB::raw('SUM(quantity) as qty_sold'))
            ->whereHas('order', fn ($q) => $q->where('status', '!=', OrderStatus::Anulado->value)
                ->whereBetween('created_at', [$from, $to]))
            ->groupBy('product_id')
            ->orderByDesc('qty_sold')
            ->limit(10)
            ->get()
            ->load('product');

        $avgStockValue = (float) Product::query()
            ->selectRaw('SUM(stock * purchase_price) as v')
            ->value('v') ?? 0;

        $stockRotation = $avgStockValue > 0 ? round($cogs / $avgStockValue, 2) : 0;

        // Proxy for “cash in” KPI on Home: customer collections this month (not a full cash ledger).
        $cashIn = (float) CustomerPayment::query()->whereBetween('created_at', [$from, $to])->sum('amount');
        $cashOutPurchases = (float) AccountingEntry::query()
            ->where('type', 'expense')
            ->where('category', 'purchases')
            ->whereBetween('entry_date', [$from->toDateString(), $to->toDateString()])
            ->sum('amount');
        $cashOutExpenses = (float) Expense::query()->whereBetween('expense_date', [$from, $to])->sum('amount');

        $overdueSuppliers = Supplier::query()
            ->where('balance', '>', 0)
            ->where('payment_terms_days', '>', 0)
            ->orderByDesc('balance')
            ->limit(10)
            ->get();

        $salesByDay = Order::query()
            ->where('status', '!=', OrderStatus::Anulado->value)
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as d, SUM(total) as total')
            ->groupBy('d')
            ->orderBy('d')
            ->pluck('total', 'd');

        $purchasesByDay = PurchaseOrder::query()
            ->whereIn('status', [PurchaseOrderStatus::Partial->value, PurchaseOrderStatus::Received->value])
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as d, SUM(total) as total')
            ->groupBy('d')
            ->orderBy('d')
            ->pluck('total', 'd');

        return view('dashboard.index', compact(
            'salesTotal',
            'purchasesTotal',
            'cogs',
            'grossMargin',
            'customerDebt',
            'supplierDebt',
            'lowStock',
            'outOfStockCount',
            'belowMinimumCount',
            'criticalStockCount',
            'suppliersWithBalance',
            'topProducts',
            'stockRotation',
            'cashIn',
            'cashOutPurchases',
            'cashOutExpenses',
            'overdueSuppliers',
            'salesByDay',
            'purchasesByDay',
            'from',
            'to'
        ));
    }
}
