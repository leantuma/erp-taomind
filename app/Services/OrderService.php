<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\AccountingEntry;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Seller;
use App\Enums\StockMovementType;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected StockService $stockService,
        protected AccountService $accountService,
        protected PricingService $pricingService,
        protected JournalService $journalService
    ) {}

    /**
     * @param  array<int, array{product_id: int, quantity: string|float, unit_price?: string|float|null}>  $items
     */
    public function createOrder(
        Customer $customer,
        ?Seller $seller,
        array $items,
        string $paymentMethod = 'cash',
        bool $isCredit = false,
        ?string $notes = null
    ): Order {
        return DB::transaction(function () use ($customer, $seller, $items, $paymentMethod, $isCredit, $notes): Order {
            $order = Order::query()->create([
                'customer_id' => $customer->id,
                'seller_id' => $seller?->id,
                'order_number' => $this->generateOrderNumber(),
                'status' => OrderStatus::Presupuesto,
                'payment_method' => $paymentMethod,
                'payment_status' => PaymentStatus::Pending,
                'is_credit' => $isCredit,
                'subtotal' => 0,
                'tax' => 0,
                'discount' => 0,
                'total' => 0,
                'notes' => $notes,
            ]);

            $subtotal = '0';
            foreach ($items as $row) {
                $product = Product::query()->findOrFail($row['product_id']);
                $qty = (string) $row['quantity'];
                $unitPrice = isset($row['unit_price']) && $row['unit_price'] !== null
                    ? (string) $row['unit_price']
                    : $this->pricingService->getPriceForCustomer($product, $customer);
                $line = bcmul($unitPrice, $qty, 2);

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $line,
                ]);

                $subtotal = bcadd($subtotal, $line, 2);
            }

            $order->update([
                'subtotal' => $subtotal,
                'total' => $subtotal,
            ]);

            return $order->fresh(['items.product']);
        });
    }

    public function calculateTotals(Order $order): void
    {
        $order->load('items');
        $subtotal = '0';
        foreach ($order->items as $item) {
            $subtotal = bcadd($subtotal, (string) $item->subtotal, 2);
        }
        $withTax = bcadd($subtotal, (string) $order->tax, 2);
        $total = bcsub($withTax, (string) $order->discount, 2);

        $order->update([
            'subtotal' => $subtotal,
            'total' => $total,
        ]);
    }

    public function confirmOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $order->load('items.product', 'customer');

            if ($order->status !== OrderStatus::Presupuesto) {
                throw new \RuntimeException(__('Only pending orders can be confirmed.'));
            }

            foreach ($order->items as $item) {
                $this->stockService->decreaseStock(
                    $item->product,
                    (string) $item->quantity,
                    StockMovementType::Sale,
                    $order
                );
            }

            $paymentStatus = $order->is_credit ? PaymentStatus::Pending : PaymentStatus::Paid;

            $order->update([
                'status' => OrderStatus::Pendiente,
                'payment_status' => $paymentStatus,
            ]);

            if ($order->is_credit) {
                $this->accountService->registerSaleDebt($order->customer, $order->fresh());
            }

            AccountingEntry::query()->create([
                'type' => 'income',
                'category' => 'sales',
                'amount' => (string) $order->total,
                'description' => __('Sale :number', ['number' => $order->order_number]),
                'reference_type' => $order->getMorphClass(),
                'reference_id' => $order->getKey(),
                'entry_date' => now()->toDateString(),
            ]);

            try {
                $this->journalService->postSaleEntry($order->fresh());
            } catch (\Throwable) {
                // Silently skip if chart accounts are not yet seeded
            }

            return $order->fresh(['items', 'customer']);
        });
    }

    public function cancelOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $order->load('items.product');

            if ($order->status === OrderStatus::Anulado) {
                return $order;
            }

            if ($order->status === OrderStatus::Pendiente) {
                foreach ($order->items as $item) {
                    $this->stockService->increaseStock(
                        $item->product,
                        (string) $item->quantity,
                        StockMovementType::Return,
                        $order,
                        __('Cancellation restore')
                    );
                }
            }

            $order->update(['status' => OrderStatus::Anulado]);

            return $order->fresh();
        });
    }

    public function updateStatus(Order $order, OrderStatus $status): Order
    {
        $order->update(['status' => $status]);

        return $order->fresh();
    }

    protected function generateOrderNumber(): string
    {
        $prefix = 'SO-'.now()->format('Ymd').'-';

        $last = Order::query()
            ->where('order_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->first();

        $next = 1;
        if ($last && preg_match('/-(\d+)$/', (string) $last->order_number, $m)) {
            $next = (int) $m[1] + 1;
        }

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
