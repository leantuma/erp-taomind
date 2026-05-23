<?php

namespace App\Services;

use App\Enums\JournalEntryStatus;
use App\Models\ChartAccount;
use App\Models\JournalEntry;
use App\Models\Order;
use App\Models\PurchaseOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class JournalService
{
    /**
     * Create and immediately post a journal entry from an array of lines.
     *
     * @param  array<int, array{account_code: string, debit?: float|string, credit?: float|string, description?: string}>  $lines
     */
    public function post(
        string $description,
        string $entryDate,
        array $lines,
        ?Model $reference = null,
        ?string $notes = null
    ): JournalEntry {
        return DB::transaction(function () use ($description, $entryDate, $lines, $reference, $notes): JournalEntry {
            $entry = JournalEntry::query()->create([
                'entry_number' => $this->nextEntryNumber(),
                'entry_date' => $entryDate,
                'description' => $description,
                'status' => JournalEntryStatus::Posted->value,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'notes' => $notes,
            ]);

            foreach ($lines as $line) {
                $account = ChartAccount::query()->where('code', $line['account_code'])->firstOrFail();

                $entry->lines()->create([
                    'chart_account_id' => $account->id,
                    'debit' => $line['debit'] ?? 0,
                    'credit' => $line['credit'] ?? 0,
                    'description' => $line['description'] ?? null,
                ]);
            }

            if (! $entry->isBalanced()) {
                throw new RuntimeException("Journal entry {$entry->entry_number} is not balanced.");
            }

            return $entry;
        });
    }

    /**
     * Build and post the journal entry for a confirmed sale.
     * DR: Cuentas a Cobrar / Caja  |  CR: Ventas + IVA Débito Fiscal
     */
    public function postSaleEntry(Order $order): JournalEntry
    {
        $total = (float) $order->total;
        $ivaAmount = (float) ($order->iva_amount ?? 0);
        $netAmount = $total - $ivaAmount;

        $debitAccount = $order->is_credit ? '1.1.03' : '1.1.01';

        return $this->post(
            description: "Venta {$order->invoice_type?->label()} {$order->invoice_number} - {$order->order_number}",
            entryDate: $order->created_at->toDateString(),
            lines: [
                ['account_code' => $debitAccount, 'debit' => $total, 'description' => "Venta {$order->order_number}"],
                ['account_code' => '4.1.01', 'credit' => $netAmount, 'description' => "Ventas {$order->order_number}"],
                ['account_code' => '2.1.02', 'credit' => $ivaAmount, 'description' => "IVA Débito Fiscal {$order->order_number}"],
            ],
            reference: $order,
        );
    }

    /**
     * Build and post the journal entry for a confirmed purchase.
     * DR: Mercaderías + IVA Crédito Fiscal  |  CR: Cuentas a Pagar / Caja
     */
    public function postPurchaseEntry(PurchaseOrder $purchaseOrder): JournalEntry
    {
        $total = (float) $purchaseOrder->total;
        $ivaAmount = (float) ($purchaseOrder->iva_amount ?? 0);
        $netAmount = $total - $ivaAmount;

        $creditAccount = $purchaseOrder->is_credit ? '2.1.01' : '1.1.01';

        return $this->post(
            description: "Compra {$purchaseOrder->invoice_type?->label()} {$purchaseOrder->invoice_number} - {$purchaseOrder->order_number}",
            entryDate: now()->toDateString(),
            lines: [
                ['account_code' => '1.1.06', 'debit' => $netAmount, 'description' => "Compras {$purchaseOrder->order_number}"],
                ['account_code' => '1.1.04', 'debit' => $ivaAmount, 'description' => "IVA Crédito Fiscal {$purchaseOrder->order_number}"],
                ['account_code' => $creditAccount, 'credit' => $total, 'description' => "Proveedor {$purchaseOrder->order_number}"],
            ],
            reference: $purchaseOrder,
        );
    }

    private function nextEntryNumber(): string
    {
        $year = now()->year;
        $last = JournalEntry::query()
            ->whereYear('created_at', $year)
            ->lockForUpdate()
            ->max('id') ?? 0;

        return sprintf('AS-%s-%05d', $year, $last + 1);
    }
}
