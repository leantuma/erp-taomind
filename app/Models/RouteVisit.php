<?php

namespace App\Models;

use App\Enums\RouteVisitStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteVisit extends Model
{
    protected $fillable = [
        'route_customer_id',
        'visit_date',
        'visited_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'visited_at' => 'datetime',
            'status' => RouteVisitStatus::class,
        ];
    }

    public function routeCustomer(): BelongsTo
    {
        return $this->belongsTo(RouteCustomer::class);
    }
}
