<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierPaymentRequest;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierPaymentController extends Controller
{
    public function __construct(
        protected AccountService $accountService
    ) {}

    public function index(): View
    {
        $payments = SupplierPayment::query()->with('supplier')->latest()->paginate(15);

        return view('payments.suppliers.index', compact('payments'));
    }

    public function create(): View
    {
        $suppliers = Supplier::query()->active()->orderBy('name')->get();

        return view('payments.suppliers.create', compact('suppliers'));
    }

    public function store(StoreSupplierPaymentRequest $request): RedirectResponse
    {
        $supplier = Supplier::query()->findOrFail($request->validated('supplier_id'));

        $payment = $this->accountService->registerSupplierPayment(
            $supplier,
            $request->validated('amount'),
            $request->validated('payment_method'),
            $request->validated('reference'),
            $request->validated('notes')
        );

        $ids = $request->validated('purchase_order_ids') ?? [];
        $allocations = $request->validated('allocations') ?? [];

        if ($ids !== [] && count($ids) === count($allocations)) {
            $sync = [];
            foreach ($ids as $i => $poId) {
                $sync[$poId] = ['amount' => $allocations[$i]];
            }
            $payment->purchaseOrders()->sync($sync);
        }

        return redirect()->route('supplier-payments.index')->with('status', __('Payment recorded.'));
    }

    public function show(SupplierPayment $supplierPayment): View
    {
        $supplierPayment->load(['supplier', 'purchaseOrders']);

        return view('payments.suppliers.show', compact('supplierPayment'));
    }
}
