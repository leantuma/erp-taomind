<?php

namespace App\Models;

use Database\Factories\CobranzaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cobranza extends Model
{
    /** @use HasFactory<CobranzaFactory> */
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'medio_pago_id',
        'monto',
        'fecha',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'fecha' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function medioDePago(): BelongsTo
    {
        return $this->belongsTo(MedioDePago::class, 'medio_pago_id');
    }

    public function pedidos(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'cobranza_pedido')
            ->withPivot('monto_imputado')
            ->withTimestamps();
    }
}
