<?php

namespace App\Events;

use App\Models\Cobranza;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CobranzaRegistrada
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public readonly Cobranza $cobranza) {}
}
