<?php

namespace App\Services;

use App\Enums\MovimientoCCtipo;
use App\Enums\OrderStatus;
use App\Events\CobroRegistrado;
use App\Events\PedidoCobrado;
use App\Models\Cobro;
use App\Models\Customer;
use App\Models\CustomerAccountMovement;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class RegistrarCobroService
{
    public function execute(
        Order $pedido,
        string $monto,
        int $medioPagoId,
        string $fecha,
        ?string $notas = null
    ): Cobro {
        return DB::transaction(function () use ($pedido, $monto, $medioPagoId, $fecha, $notas): Cobro {
            $pedido = Order::lockForUpdate()->findOrFail($pedido->id);

            if (bccomp($monto, '0', 2) <= 0) {
                throw new \InvalidArgumentException('El monto del cobro debe ser mayor a cero.');
            }

            if (bccomp($monto, (string) $pedido->saldo, 2) > 0) {
                throw new \InvalidArgumentException('El monto del cobro no puede superar el saldo pendiente.');
            }

            $cobro = Cobro::create([
                'order_id' => $pedido->id,
                'customer_id' => $pedido->customer_id,
                'medio_pago_id' => $medioPagoId,
                'monto' => $monto,
                'fecha' => $fecha,
                'notas' => $notas,
            ]);

            $nuevoSaldo = bcsub((string) $pedido->saldo, $monto, 2);
            $pedido->update(['saldo' => $nuevoSaldo]);

            $customer = Customer::lockForUpdate()->findOrFail($pedido->customer_id);
            $nuevoBalance = bcsub((string) $customer->balance, $monto, 2);
            $customer->update(['balance' => $nuevoBalance]);

            CustomerAccountMovement::create([
                'customer_id' => $pedido->customer_id,
                'type' => MovimientoCCtipo::Haber,
                'amount' => $monto,
                'balance_after' => $nuevoBalance,
                'description' => 'Cobro pedido '.$pedido->order_number,
                'movable_type' => $cobro->getMorphClass(),
                'movable_id' => $cobro->id,
            ]);

            if (bccomp($nuevoSaldo, '0', 2) <= 0) {
                $pedido->update(['status' => OrderStatus::Cobrado]);
                $pedido->refresh();
                CobroRegistrado::dispatch($cobro);
                PedidoCobrado::dispatch($pedido);

                return $cobro;
            }

            CobroRegistrado::dispatch($cobro);

            return $cobro;
        });
    }
}
