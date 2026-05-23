<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Presupuesto = 'presupuesto';
    case Pendiente = 'pendiente';
    case Despachado = 'despachado';
    case Cobrado = 'cobrado';
    case Anulado = 'anulado';
}
