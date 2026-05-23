<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Seller;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(): View
    {
        $orders = Order::query()->with(['customer', 'seller'])->latest()->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $customers = Customer::query()->active()->orderBy('name')->get();
        $sellers = Seller::query()->active()->orderBy('name')->get();

        return view('orders.create', compact('customers', 'sellers'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $customer = Customer::query()->findOrFail($request->validated('customer_id'));
        $seller = $request->filled('seller_id') ? Seller::query()->find($request->validated('seller_id')) : null;

        $order = $this->orderService->createOrder(
            $customer,
            $seller,
            $request->validated('items'),
            $request->validated('payment_method'),
            $request->boolean('is_credit'),
            $request->validated('notes')
        );

        return redirect()->route('orders.show', $order)->with('status', __('Order created.'));
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'customer', 'seller']);

        return view('orders.show', compact('order'));
    }

    public function confirm(Order $order): RedirectResponse
    {
        $this->orderService->confirmOrder($order);

        return redirect()->route('orders.show', $order)->with('status', __('Order confirmed.'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->orderService->cancelOrder($order);

        return redirect()->route('orders.show', $order)->with('status', __('Order cancelled.'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        if (! in_array($order->status, [OrderStatus::Pendiente, OrderStatus::Anulado], true)) {
            return redirect()->route('orders.show', $order)->withErrors(__('Only pending or cancelled orders can be deleted.'));
        }

        $order->delete();

        return redirect()->route('orders.index')->with('status', __('Order deleted.'));
    }
}
