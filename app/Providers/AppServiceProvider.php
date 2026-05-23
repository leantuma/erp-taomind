<?php

namespace App\Providers;

use App\Events\CobranzaRegistrada;
use App\Events\CobroRegistrado;
use App\Events\FacturaEmitida;
use App\Events\PedidoAnulado;
use App\Events\PedidoCobrado;
use App\Events\PedidoConfirmado;
use App\Events\PedidoDespachado;
use App\Events\PresupuestoCreado;
use App\Listeners\LogEventosVentas;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $eventosVentas = [
            PresupuestoCreado::class,
            PedidoConfirmado::class,
            PedidoDespachado::class,
            PedidoCobrado::class,
            PedidoAnulado::class,
            CobroRegistrado::class,
            CobranzaRegistrada::class,
            FacturaEmitida::class,
        ];

        foreach ($eventosVentas as $evento) {
            Event::listen($evento, LogEventosVentas::class);
        }
    }
}
