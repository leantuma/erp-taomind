<?php

namespace App\Services;

use App\Enums\MovimientoCCtipo;
use App\Enums\OrderStatus;
use App\Events\CobranzaRegistrada;
use App\Events\PedidoCobrado;
use App\Models\Cobranza;
use App\Models\Customer;
use App\Models\CustomerAccountMovement;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class RegistrarCobranzaService
{
    /**
     * @param  array<int, array{order_id: int, monto: string}>  $imputaciones
     */
    public function execute(
        int $clienteId,
        string $monto,
        int $medioPagoId,
        string $fecha,
        array $imputaciones,
        ?string $notas = null
    ): Cobranza {
        return DB::transaction(function () use ($clienteId, $monto, $medioPagoId, $fecha, $imputaciones, $notas): Cobranza {
            $sumaImputaciones = array_reduce(
                $imputaciones,
                fn (string $carry, array $imp) => bcadd($carry, $imp['monto'], 2),
                '0.00'
            );

            if (bccomp($sumaImputaciones, $monto, 2) !== 0) {
                throw new \InvalidArgumentException(
                    'La suma de imputaciones ('.$sumaImputaciones.') debe coincidir con el monto de la cobranza ('.$monto.').'
                );
            }

            $orderIds = array_column($imputaciones, 'order_id');
            $pedidos = Order::lockForUpdate()->whereIn('id', $orderIds)->get()->keyBy('id');

            foreach ($pedidos as $pedido) {
                if ((int) $pedido->customer_id !== $clienteId) {
                    throw new \InvalidArgumentException('El pedido '.$pedido->order_number.' no pertenece al cliente indicado.');
                }
            }

            $cobranza = Cobranza::create([
                'customer_id' => $clienteId,
                'medio_pago_id' => $medioPagoId,
                'monto' => $monto,
                'fecha' => $fecha,
                'notas' => $notas,
            ]);

            foreach ($imputaciones as $imp) {
                $pedido = $pedidos->get($imp['order_id']);

                $nuevoSaldo = bcsub((string) $pedido->saldo, $imp['monto'], 2);
                $pedido->update(['saldo' => $nuevoSaldo]);

                $cobranza->pedidos()->attach($pedido->id, ['monto_imputado' => $imp['monto']]);

                if (bccomp($nuevoSaldo, '0', 2) <= 0) {
                    $pedido->update(['status' => OrderStatus::Cobrado]);
                    $pedido->refresh();
                    PedidoCobrado::dispatch($pedido);
                }
            }

            $customer = Customer::lockForUpdate()->findOrFail($clienteId);
            $nuevoBalance = bcsub((string) $customer->balance, $monto, 2);
            $customer->update(['balance' => $nuevoBalance]);

            CustomerAccountMovement::create([
                'customer_id' => $clienteId,
                'type' => MovimientoCCtipo::Haber,
                'amount' => $monto,
                'balance_after' => $nuevoBalance,
                'description' => 'Cobranza #'.$cobranza->id,
                'movable_type' => $cobranza->getMorphClass(),
                'movable_id' => $cobranza->id,
            ]);

            CobranzaRegistrada::dispatch($cobranza);

            return $cobranza;
        });
    }
}
