<?php

namespace App\Events;

use App\Models\Cobro;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CobroRegistrado
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public readonly Cobro $cobro) {}
}
