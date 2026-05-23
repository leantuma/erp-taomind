<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SupplierAccountMovement extends Model
{
    protected $fillable = [
        'supplier_id',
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
            'amount' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movable(): MorphTo
    {
        return $this->morphTo();
    }
}
