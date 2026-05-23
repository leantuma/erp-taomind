<?php

namespace App\Listeners;

use App\Events\CobranzaRegistrada;
use App\Events\CobroRegistrado;
use App\Events\FacturaEmitida;
use App\Events\PedidoAnulado;
use App\Events\PedidoCobrado;
use App\Events\PedidoConfirmado;
use App\Events\PedidoDespachado;
use App\Events\PresupuestoCreado;
use Illuminate\Support\Facades\Log;

class LogEventosVentas
{
    public function handle(object $event): void
    {
        $message = match (true) {
            $event instanceof PresupuestoCreado => 'Presupuesto creado: '.$event->pedido->order_number,
            $event instanceof PedidoConfirmado => 'Pedido confirmado: '.$event->pedido->order_number,
            $event instanceof PedidoDespachado => 'Pedido despachado: '.$event->pedido->order_number,
            $event instanceof PedidoCobrado => 'Pedido cobrado: '.$event->pedido->order_number,
            $event instanceof PedidoAnulado => 'Pedido anulado: '.$event->pedido->order_number,
            $event instanceof CobroRegistrado => 'Cobro registrado: $'.$event->cobro->monto.' en pedido #'.$event->cobro->order_id,
            $event instanceof CobranzaRegistrada => 'Cobranza registrada: $'.$event->cobranza->monto.' cliente #'.$event->cobranza->customer_id,
            $event instanceof FacturaEmitida => 'Factura emitida: tipo '.$event->factura->tipo.' $'.$event->factura->monto,
            default => 'Evento desconocido: '.get_class($event),
        };

        Log::channel('stack')->info('[Ventas] '.$message);
    }
}
