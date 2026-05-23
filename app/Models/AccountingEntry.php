<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AccountingEntry extends Model
{
    protected $fillable = [
        'type',
        'category',
        'amount',
        'description',
        'reference_type',
        'reference_id',
        'entry_date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'entry_date' => 'date',
        ];
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
