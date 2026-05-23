<?php

namespace App\Models;

use App\Enums\MovimientoCCtipo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CustomerAccountMovement extends Model
{
    protected $fillable = [
        'customer_id',
        'type',
        'amount',
        'balance_after',
        'description',
        'movable_type',
        'movable_id',
    ];

    protected function casts(): array
    {
        return [
            'type' => MovimientoCCtipo::class,
            'amount' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function movable(): MorphTo
    {
        return $this->morphTo();
    }
}
