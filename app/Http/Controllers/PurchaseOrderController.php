<?php

namespace App\Http\Controllers;

use App\Enums\InvoiceType;
use App\Http\Requests\RegisterPurchaseInvoiceRequest;
use App\Http\Requests\StorePurchaseOrderRequest;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Services\PurchaseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function __construct(
        protected PurchaseService $purchaseService
    ) {}

    public function index(): View
    {
        $purchaseOrders = PurchaseOrder::query()->with('supplier')->latest()->paginate(15);

        return view('purchase-orders.index', compact('purchaseOrders'));
    }

    public function create(): View
    {
        $suppliers = Supplier::query()->active()->orderBy('name')->get();
        $invoiceTypes = InvoiceType::forPurchases();

        return view('purchase-orders.create', compact('suppliers', 'invoiceTypes'));
    }

    public function store(StorePurchaseOrderRequest $request): RedirectResponse
    {
        $supplier = Supplier::query()->findOrFail($request->validated('supplier_id'));

        $po = $this->purchaseService->createPurchaseOrder(
            supplier: $supplier,
            items: $request->validated('items'),
            expectedDate: $request->validated('expected_date'),
            isCredit: $request->boolean('is_credit', true),
            notes: $request->validated('notes'),
            invoiceType: $request->validated('invoice_type'),
            invoiceNumber: $request->validated('invoice_number'),
        );

        return redirect()->route('purchase-orders.show', $po)->with('status', __('Purchase order created.'));
    }

    public function show(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load(['items.product', 'supplier', 'goodsReceipts']);
        $invoiceTypes = InvoiceType::forPurchases();

        return view('purchase-orders.show', compact('purchaseOrder', 'invoiceTypes'));
    }

    public function registerInvoice(RegisterPurchaseInvoiceRequest $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $this->purchaseService->registerInvoice(
            $purchaseOrder,
            $request->validated('invoice_type'),
            $request->validated('invoice_number'),
        );

        return redirect()->route('purchase-orders.show', $purchaseOrder)
            ->with('status', __('Invoice registered.'));
    }

    public function destroy(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $this->purchaseService->cancelPurchaseOrder($purchaseOrder);

        return redirect()->route('purchase-orders.index')->with('status', __('Purchase order cancelled.'));
    }
}
