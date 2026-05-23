<?php

namespace App\Services;

use App\Enums\MovimientoCCtipo;
use App\Models\Customer;
use App\Models\CustomerAccountMovement;
use App\Models\CustomerPayment;
use App\Models\Order;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\SupplierAccountMovement;
use App\Models\SupplierPayment;
use Illuminate\Support\Facades\DB;

class AccountService
{
    public function registerSaleDebt(Customer $customer, Order $order): CustomerAccountMovement
    {
        return DB::transaction(function () use ($customer, $order): CustomerAccountMovement {
            $customer->refresh();
            $amount = (string) $order->total;
            $newBalance = bcadd((string) $customer->balance, $amount, 2);

            $customer->update(['balance' => $newBalance]);

            return CustomerAccountMovement::query()->create([
                'customer_id' => $customer->id,
                'type' => MovimientoCCtipo::Debe,
                'amount' => $amount,
                'balance_after' => $newBalance,
                'description' => __('Order :number', ['number' => $order->order_number]),
                'movable_type' => $order->getMorphClass(),
                'movable_id' => $order->getKey(),
            ]);
        });
    }

    public function registerCustomerPayment(
        Customer $customer,
        string|float $amount,
        string $paymentMethod,
        ?string $reference,
        ?string $notes,
        ?Order $order = null
    ): CustomerPayment {
        return DB::transaction(function () use ($customer, $amount, $paymentMethod, $reference, $notes, $order): CustomerPayment {
            $customer->refresh();
            $amt = (string) $amount;
            $newBalance = bcsub((string) $customer->balance, $amt, 2);

            $customer->update(['balance' => $newBalance]);

            $payment = CustomerPayment::query()->create([
                'customer_id' => $customer->id,
                'order_id' => $order?->id,
                'amount' => $amt,
                'payment_method' => $paymentMethod,
                'reference' => $reference,
                'notes' => $notes,
            ]);

            CustomerAccountMovement::query()->create([
                'customer_id' => $customer->id,
                'type' => MovimientoCCtipo::Haber,
                'amount' => '-'.$amt,
                'balance_after' => $newBalance,
                'description' => __('Customer payment'),
                'movable_type' => $payment->getMorphClass(),
                'movable_id' => $payment->getKey(),
            ]);

            return $payment;
        });
    }

    public function registerPurchaseDebt(Supplier $supplier, PurchaseOrder $purchaseOrder, string|float $amount): SupplierAccountMovement
    {
        return DB::transaction(function () use ($supplier, $purchaseOrder, $amount): SupplierAccountMovement {
            $supplier->refresh();
            $amt = (string) $amount;
            $newBalance = bcadd((string) $supplier->balance, $amt, 2);

            $supplier->update(['balance' => $newBalance]);

            return SupplierAccountMovement::query()->create([
                'supplier_id' => $supplier->id,
                'type' => 'purchase',
                'amount' => $amt,
                'balance_after' => $newBalance,
                'description' => __('Purchase order :number', ['number' => $purchaseOrder->order_number]),
                'movable_type' => $purchaseOrder->getMorphClass(),
                'movable_id' => $purchaseOrder->getKey(),
            ]);
        });
    }

    public function registerSupplierPayment(
        Supplier $supplier,
        string|float $amount,
        string $paymentMethod,
        ?string $reference,
        ?string $notes
    ): SupplierPayment {
        return DB::transaction(function () use ($supplier, $amount, $paymentMethod, $reference, $notes): SupplierPayment {
            $supplier->refresh();
            $amt = (string) $amount;
            $newBalance = bcsub((string) $supplier->balance, $amt, 2);

            $supplier->update(['balance' => $newBalance]);

            $payment = SupplierPayment::query()->create([
                'supplier_id' => $supplier->id,
                'amount' => $amt,
                'payment_method' => $paymentMethod,
                'reference' => $reference,
                'notes' => $notes,
            ]);

            SupplierAccountMovement::query()->create([
                'supplier_id' => $supplier->id,
                'type' => 'payment',
                'amount' => '-'.$amt,
                'balance_after' => $newBalance,
                'description' => __('Supplier payment'),
                'movable_type' => $payment->getMorphClass(),
                'movable_id' => $payment->getKey(),
            ]);

            return $payment;
        });
    }

    public function getCustomerBalance(Customer $customer): string
    {
        $customer->refresh();

        return (string) $customer->balance;
    }

    public function getSupplierBalance(Supplier $supplier): string
    {
        $supplier->refresh();

        return (string) $supplier->balance;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, CustomerAccountMovement|\Illuminate\Database\Eloquent\Model>
     */
    public function getCustomerStatement(Customer $customer)
    {
        return $customer->accountMovements()->latest()->get();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, SupplierAccountMovement|\Illuminate\Database\Eloquent\Model>
     */
    public function getSupplierStatement(Supplier $supplier)
    {
        return $supplier->accountMovements()->latest()->get();
    }
}
