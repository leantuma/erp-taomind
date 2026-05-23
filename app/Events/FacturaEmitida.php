<?php

namespace App\Events;

use App\Models\Factura;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FacturaEmitida
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public readonly Factura $factura) {}
}
