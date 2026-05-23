<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\AccountingEntry;
use App\Models\Expense;
use App\Models\Order;
use App\Models\PurchaseOrder;
use App\Models\TaxWithholding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function index(): View
    {
        $entries = AccountingEntry::query()->latest()->limit(50)->get();

        return view('accounting.index', compact('entries'));
    }

    public function cashFlow(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $income = AccountingEntry::query()
            ->where('type', 'income')
            ->whereBetween('entry_date', [$from, $to])
            ->sum('amount');

        $expense = AccountingEntry::query()
            ->where('type', 'expense')
            ->whereBetween('entry_date', [$from, $to])
            ->sum('amount');

        $operatingExpenses = Expense::query()
            ->whereBetween('expense_date', [$from, $to])
            ->sum('amount');

        return view('accounting.cash-flow', compact('income', 'expense', 'operatingExpenses', 'from', 'to'));
    }

    public function balance(): View
    {
        $ar = DB::table('customers')->sum('balance');
        $ap = DB::table('suppliers')->sum('balance');
        $cash = 0;

        $totalWithholdingsReceived = TaxWithholding::query()->received()->sum('amount');

        return view('accounting.balance', compact('ar', 'ap', 'cash', 'totalWithholdingsReceived'));
    }

    public function profitLoss(Request $request): View
    {
        $from = $request->input('from', now()->startOfYear()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $sales = (float) Order::query()
            ->where('status', '!=', OrderStatus::Anulado->value)
            ->whereBetween('created_at', [$from, $to.' 23:59:59'])
            ->sum('total');

        $cogs = (float) (DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', '!=', OrderStatus::Anulado->value)
            ->whereBetween('orders.created_at', [$from, $to.' 23:59:59'])
            ->selectRaw('COALESCE(SUM(order_items.quantity * products.purchase_price), 0) as cogs')
            ->value('cogs') ?? 0);

        $expenses = (float) Expense::query()
            ->whereBetween('expense_date', [$from, $to])
            ->sum('amount');

        $gross = $sales - $cogs;
        $net = $gross - $expenses;

        return view('accounting.profit-loss', compact('sales', 'cogs', 'expenses', 'gross', 'net', 'from', 'to'));
    }

    public function ivaVentas(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $orders = Order::query()
            ->with('customer')
            ->where('status', '!=', OrderStatus::Anulado->value)
            ->whereBetween('created_at', [$from, $to.' 23:59:59'])
            ->whereNotNull('invoice_type')
            ->orderBy('created_at')
            ->get();

        $totalNeto = $orders->sum('net_amount');
        $totalIva = $orders->sum('iva_amount');
        $totalBruto = $orders->sum('total');

        return view('accounting.iva-ventas', compact('orders', 'totalNeto', 'totalIva', 'totalBruto', 'from', 'to'));
    }

    public function ivaCompras(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $purchaseOrders = PurchaseOrder::query()
            ->with('supplier')
            ->whereBetween('created_at', [$from, $to.' 23:59:59'])
            ->whereNotNull('invoice_type')
            ->orderBy('created_at')
            ->get();

        $totalNeto = $purchaseOrders->sum('net_amount');
        $totalIva = $purchaseOrders->sum('iva_amount');
        $totalBruto = $purchaseOrders->sum('total');

        return view('accounting.iva-compras', compact('purchaseOrders', 'totalNeto', 'totalIva', 'totalBruto', 'from', 'to'));
    }
}
