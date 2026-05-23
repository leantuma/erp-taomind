<?php

namespace App\Models;

use App\Enums\WithholdingType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TaxWithholding extends Model
{
    protected $fillable = [
        'type',
        'province',
        'amount',
        'rate',
        'base_amount',
        'withholding_date',
        'certificate_number',
        'subject_type',
        'subject_id',
        'direction',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => WithholdingType::class,
            'amount' => 'decimal:2',
            'rate' => 'decimal:4',
            'base_amount' => 'decimal:2',
            'withholding_date' => 'date',
        ];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function isReceived(): bool
    {
        return $this->direction === 'received';
    }

    public function isApplied(): bool
    {
        return $this->direction === 'applied';
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<static>  $query
     * @return \Illuminate\Database\Eloquent\Builder<static>
     */
    public function scopeReceived($query)
    {
        return $query->where('direction', 'received');
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<static>  $query
     * @return \Illuminate\Database\Eloquent\Builder<static>
     */
    public function scopeApplied($query)
    {
        return $query->where('direction', 'applied');
    }
}
