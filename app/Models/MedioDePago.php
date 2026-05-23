<?php

namespace App\Models;

use Database\Factories\MedioDePagoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedioDePago extends Model
{
    /** @use HasFactory<MedioDePagoFactory> */
    use HasFactory;

    protected $table = 'medios_de_pago';

    protected $fillable = [
        'nombre',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function cobros(): HasMany
    {
        return $this->hasMany(Cobro::class, 'medio_pago_id');
    }

    public function cobranzas(): HasMany
    {
        return $this->hasMany(Cobranza::class, 'medio_pago_id');
    }
}
