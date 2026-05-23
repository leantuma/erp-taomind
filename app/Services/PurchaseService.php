<?php

namespace App\Services;

use App\Enums\PurchaseOrderStatus;
use App\Models\AccountingEntry;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Enums\StockMovementType;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public function __construct(
        protected StockService $stockService,
        protected AccountService $accountService,
        protected JournalService $journalService
    ) {}

    /**
     * @param  array<int, array{product_id: int, quantity: string|float, unit_price: string|float}>  $items
     */
    public function createPurchaseOrder(
        Supplier $supplier,
        array $items,
        ?string $expectedDate = null,
        bool $isCredit = true,
        ?string $notes = null,
        ?string $invoiceType = null,
        ?string $invoiceNumber = null,
    ): PurchaseOrder {
        return DB::transaction(function () use ($supplier, $items, $expectedDate, $isCredit, $notes, $invoiceType, $invoiceNumber): PurchaseOrder {
            $po = PurchaseOrder::query()->create([
                'supplier_id' => $supplier->id,
                'order_number' => $this->generatePurchaseOrderNumber(),
                'invoice_type' => $invoiceType,
                'invoice_number' => $invoiceNumber,
                'status' => PurchaseOrderStatus::Pending,
                'subtotal' => 0,
                'tax' => 0,
                'iva_amount' => 0,
                'net_amount' => 0,
                'total' => 0,
                'expected_date' => $expectedDate,
                'is_credit' => $isCredit,
                'notes' => $notes,
            ]);

            $netAmount = '0';
            $ivaAmount = '0';

            foreach ($items as $row) {
                $product = Product::query()->findOrFail($row['product_id']);
                $qty = (string) $row['quantity'];
                $unit = (string) $row['unit_price'];
                $lineNet = bcmul($unit, $qty, 2);
                $lineIva = bcmul($lineNet, (string) ($product->iva_rate?->rate() ?? 0.21), 2);

                PurchaseOrderItem::query()->create([
                    'purchase_order_id' => $po->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'received_quantity' => '0',
                    'unit_price' => $unit,
                    'subtotal' => $lineNet,
                ]);

                $netAmount = bcadd($netAmount, $lineNet, 2);
                $ivaAmount = bcadd($ivaAmount, $lineIva, 2);
            }

            $total = bcadd($netAmount, $ivaAmount, 2);

            $po->update([
                'subtotal' => $netAmount,
                'net_amount' => $netAmount,
                'iva_amount' => $ivaAmount,
                'total' => $total,
            ]);

            return $po->fresh(['items.product', 'supplier']);
        });
    }

    public function registerInvoice(PurchaseOrder $purchaseOrder, string $invoiceType, string $invoiceNumber): PurchaseOrder
    {
        $purchaseOrder->update([
            'invoice_type' => $invoiceType,
            'invoice_number' => $invoiceNumber,
        ]);

        return $purchaseOrder->fresh();
    }

    /**
     * @param  array<int, array{purchase_order_item_id: int, quantity_received: string|float}>  $lines
     */
    public function receiveGoods(PurchaseOrder $purchaseOrder, array $lines, ?string $notes = null): GoodsReceipt
    {
        return DB::transaction(function () use ($purchaseOrder, $lines, $notes): GoodsReceipt {
            $purchaseOrder->load('items', 'supplier');

            if (in_array($purchaseOrder->status, [PurchaseOrderStatus::Cancelled, PurchaseOrderStatus::Received], true)) {
                throw new \RuntimeException(__('Cannot receive goods for this purchase order.'));
            }

            $receipt = GoodsReceipt::query()->create([
                'purchase_order_id' => $purchaseOrder->id,
                'receipt_number' => $this->generateReceiptNumber(),
                'received_at' => now(),
                'notes' => $notes,
            ]);

            $receiptValue = '0';

            foreach ($lines as $line) {
                /** @var PurchaseOrderItem|null $poItem */
                $poItem = $purchaseOrder->items->firstWhere('id', $line['purchase_order_item_id']);
                if (! $poItem) {
                    continue;
                }

                $qty = (string) $line['quantity_received'];
                if (bccomp($qty, '0', 4) <= 0) {
                    continue;
                }

                $remaining = bcsub((string) $poItem->quantity, (string) $poItem->received_quantity, 4);
                if (bccomp($qty, $remaining, 4) > 0) {
                    throw new \InvalidArgumentException(__('Receive quantity exceeds remaining for item :id', ['id' => $poItem->id]));
                }

                $poItem->update([
                    'received_quantity' => bcadd((string) $poItem->received_quantity, $qty, 4),
                ]);

                $poItem->product->refresh();

                $this->stockService->increaseStock(
                    $poItem->product,
                    $qty,
                    StockMovementType::Purchase,
                    $receipt
                );

                GoodsReceiptItem::query()->create([
                    'goods_receipt_id' => $receipt->id,
                    'purchase_order_item_id' => $poItem->id,
                    'product_id' => $poItem->product_id,
                    'quantity_received' => $qty,
                ]);

                $lineValue = bcmul((string) $poItem->unit_price, $qty, 2);
                $receiptValue = bcadd($receiptValue, $lineValue, 2);
            }

            if (bccomp($receiptValue, '0', 2) === 0) {
                throw new \InvalidArgumentException(__('No quantities received.'));
            }

            $this->refreshPurchaseOrderStatus($purchaseOrder->fresh(['items']));

            if ($purchaseOrder->is_credit) {
                $this->accountService->registerPurchaseDebt($purchaseOrder->supplier, $purchaseOrder->fresh(), $receiptValue);
            }

            AccountingEntry::query()->create([
                'type' => 'expense',
                'category' => 'purchases',
                'amount' => $receiptValue,
                'description' => __('Purchase receipt :number', ['number' => $receipt->receipt_number]),
                'reference_type' => $receipt->getMorphClass(),
                'reference_id' => $receipt->getKey(),
                'entry_date' => now()->toDateString(),
            ]);

            try {
                $this->journalService->postPurchaseEntry($purchaseOrder->fresh());
            } catch (\Throwable) {
                // Silently skip if chart accounts are not yet seeded
            }

            return $receipt->fresh('items');
        });
    }

    public function refreshPurchaseOrderStatus(PurchaseOrder $purchaseOrder): void
    {
        $purchaseOrder->load('items');
        $allReceived = true;
        $anyReceived = false;

        foreach ($purchaseOrder->items as $item) {
            if (bccomp((string) $item->received_quantity, '0', 4) > 0) {
                $anyReceived = true;
            }
            if (bccomp((string) $item->received_quantity, (string) $item->quantity, 4) < 0) {
                $allReceived = false;
            }
        }

        if (! $anyReceived) {
            $purchaseOrder->update(['status' => PurchaseOrderStatus::Pending]);

            return;
        }

        if ($allReceived) {
            $purchaseOrder->update(['status' => PurchaseOrderStatus::Received]);

            return;
        }

        $purchaseOrder->update(['status' => PurchaseOrderStatus::Partial]);
    }

    public function cancelPurchaseOrder(PurchaseOrder $purchaseOrder): PurchaseOrder
    {
        $purchaseOrder->load('items');

        if ($purchaseOrder->status === PurchaseOrderStatus::Received) {
            throw new \RuntimeException(__('Cannot cancel a fully received purchase order.'));
        }

        $received = '0';
        foreach ($purchaseOrder->items as $item) {
            $received = bcadd($received, (string) $item->received_quantity, 4);
        }

        if (bccomp($received, '0', 4) > 0) {
            throw new \RuntimeException(__('Cannot cancel a partially received purchase order.'));
        }

        $purchaseOrder->update(['status' => PurchaseOrderStatus::Cancelled]);

        return $purchaseOrder->fresh();
    }

    protected function generatePurchaseOrderNumber(): string
    {
        $prefix = 'PO-'.now()->format('Ymd').'-';

        $last = PurchaseOrder::query()
            ->where('order_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->first();

        $next = 1;
        if ($last && preg_match('/-(\d+)$/', (string) $last->order_number, $m)) {
            $next = (int) $m[1] + 1;
        }

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    protected function generateReceiptNumber(): string
    {
        $prefix = 'GR-'.now()->format('Ymd').'-';

        $last = GoodsReceipt::query()
            ->where('receipt_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->first();

        $next = 1;
        if ($last && preg_match('/-(\d+)$/', (string) $last->receipt_number, $m)) {
            $next = (int) $m[1] + 1;
        }

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
