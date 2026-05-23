<?php

namespace App\Enums;

enum StockMovementType: string
{
    case Sale = 'sale';
    case Purchase = 'purchase';
    case Adjustment = 'adjustment';
    case Return = 'return';
}
