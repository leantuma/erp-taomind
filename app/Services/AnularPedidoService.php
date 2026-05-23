<?php

namespace App\Services;

use App\Enums\MovimientoCCtipo;
use App\Enums\OrderStatus;
use App\Events\PedidoAnulado;
use App\Models\Customer;
use App\Models\CustomerAccountMovement;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AnularPedidoService
{
    public function execute(Order $pedido): Order
    {
        return DB::transaction(function () use ($pedido): Order {
            if ($pedido->status === OrderStatus::Anulado) {
                throw new \InvalidArgumentException('El pedido ya está anulado.');
            }

            if ($pedido->status === OrderStatus::Cobrado) {
                throw new \InvalidArgumentException('No se puede anular un pedido ya cobrado.');
            }

            $pedido->load('items');

            match ($pedido->status) {
                OrderStatus::Pendiente => $this->revertirPendiente($pedido),
                OrderStatus::Despachado => $this->revertirDespachado($pedido),
                default => null,
            };

            $this->revertirMovimientoCtaCte($pedido);

            $pedido->update(['status' => OrderStatus::Anulado]);
            $pedido->refresh();

            PedidoAnulado::dispatch($pedido);

            return $pedido;
        });
    }

    private function revertirPendiente(Order $pedido): void
    {
        foreach ($pedido->items as $item) {
            $product = Product::lockForUpdate()->findOrFail($item->product_id);
            $nuevoReservado = bcsub((string) $product->stock_reservado, (string) $item->quantity, 4);
            if (bccomp($nuevoReservado, '0', 4) < 0) {
                $nuevoReservado = '0.0000';
            }
            $product->update(['stock_reservado' => $nuevoReservado]);
        }
    }

    private function revertirDespachado(Order $pedido): void
    {
        foreach ($pedido->items as $item) {
            $product = Product::lockForUpdate()->findOrFail($item->product_id);
            $nuevoStock = bcadd((string) $product->stock, (string) $item->quantity, 4);
            $product->update(['stock' => $nuevoStock]);
        }
    }

    private function revertirMovimientoCtaCte(Order $pedido): void
    {
        // El monto cobrado hasta ahora = total - saldo actual
        $montoCobrado = bcsub((string) $pedido->total, (string) $pedido->saldo, 2);
        // La deuda real neta que queda en cta cte = total - lo que ya se cobró
        $montoARevertir = (string) $pedido->saldo;

        if (bccomp($montoARevertir, '0', 2) <= 0) {
            return;
        }

        $customer = Customer::lockForUpdate()->findOrFail($pedido->customer_id);
        $nuevoBalance = bcsub((string) $customer->balance, $montoARevertir, 2);
        $customer->update(['balance' => $nuevoBalance]);

        CustomerAccountMovement::create([
            'customer_id' => $pedido->customer_id,
            'type' => MovimientoCCtipo::Haber,
            'amount' => $montoARevertir,
            'balance_after' => $nuevoBalance,
            'description' => 'Anulación pedido '.$pedido->order_number,
            'movable_type' => $pedido->getMorphClass(),
            'movable_id' => $pedido->id,
        ]);
    }
}
