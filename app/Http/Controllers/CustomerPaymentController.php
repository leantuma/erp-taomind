<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerPaymentRequest;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Order;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerPaymentController extends Controller
{
    public function __construct(
        protected AccountService $accountService
    ) {}

    public function index(): View
    {
        $payments = CustomerPayment::query()->with('customer')->latest()->paginate(15);

        return view('payments.customers.index', compact('payments'));
    }

    public function create(): View
    {
        $customers = Customer::query()->active()->orderBy('name')->get();

        return view('payments.customers.create', compact('customers'));
    }

    public function store(StoreCustomerPaymentRequest $request): RedirectResponse
    {
        $customer = Customer::query()->findOrFail($request->validated('customer_id'));
        $order = $request->filled('order_id') ? Order::query()->find($request->validated('order_id')) : null;

        $this->accountService->registerCustomerPayment(
            $customer,
            $request->validated('amount'),
            $request->validated('payment_method'),
            $request->validated('reference'),
            $request->validated('notes'),
            $order
        );

        return redirect()->route('customer-payments.index')->with('status', __('Payment recorded.'));
    }

    public function show(CustomerPayment $customerPayment): View
    {
        $customerPayment->load('customer');

        return view('payments.customers.show', compact('customerPayment'));
    }
}
