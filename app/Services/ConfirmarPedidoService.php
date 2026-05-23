<?php

namespace App\Services;

use App\Enums\MovimientoCCtipo;
use App\Enums\OrderStatus;
use App\Events\PedidoConfirmado;
use App\Models\Customer;
use App\Models\CustomerAccountMovement;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ConfirmarPedidoService
{
    public function __construct(private readonly RegistrarCobroService $registrarCobroService) {}

    /**
     * @param  array<int, array{monto: string, medio_pago_id: int, fecha: string, notas?: string|null}>  $cobros
     */
    public function execute(Order $pedido, array $cobros = []): Order
    {
        return DB::transaction(function () use ($pedido, $cobros): Order {
            if ($pedido->status !== OrderStatus::Presupuesto) {
                throw new \InvalidArgumentException('Solo se puede confirmar un pedido en estado Presupuesto.');
            }

            $pedido->load('items');

            foreach ($pedido->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);
                $nuevoReservado = bcadd((string) $product->stock_reservado, (string) $item->quantity, 4);
                $product->update(['stock_reservado' => $nuevoReservado]);
            }

            $pedido->update([
                'saldo' => $pedido->total,
                'status' => OrderStatus::Pendiente,
            ]);

            $customer = Customer::lockForUpdate()->findOrFail($pedido->customer_id);
            $nuevoBalance = bcadd((string) $customer->balance, (string) $pedido->total, 2);
            $customer->update(['balance' => $nuevoBalance]);

            CustomerAccountMovement::create([
                'customer_id' => $pedido->customer_id,
                'type' => MovimientoCCtipo::Debe,
                'amount' => (string) $pedido->total,
                'balance_after' => $nuevoBalance,
                'description' => 'Pedido confirmado '.$pedido->order_number,
                'movable_type' => $pedido->getMorphClass(),
                'movable_id' => $pedido->id,
            ]);

            foreach ($cobros as $cobroData) {
                $pedido->refresh();
                $this->registrarCobroService->execute(
                    $pedido,
                    $cobroData['monto'],
                    $cobroData['medio_pago_id'],
                    $cobroData['fecha'],
                    $cobroData['notas'] ?? null,
                );
            }

            $pedido->refresh();
            PedidoConfirmado::dispatch($pedido);

            return $pedido;
        });
    }
}
