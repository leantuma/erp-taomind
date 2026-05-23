<?php

namespace App\Models;

use App\Enums\InvoiceType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'seller_id',
        'sucursal_id',
        'order_number',
        'invoice_type',
        'invoice_number',
        'status',
        'payment_method',
        'payment_status',
        'is_credit',
        'subtotal',
        'tax',
        'iva_amount',
        'net_amount',
        'discount',
        'total',
        'saldo',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'invoice_type' => InvoiceType::class,
            'payment_status' => PaymentStatus::class,
            'is_credit' => 'boolean',
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'iva_amount' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'saldo' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cobros(): HasMany
    {
        return $this->hasMany(Cobro::class);
    }

    public function facturas(): HasMany
    {
        return $this->hasMany(Factura::class);
    }

    public function cobranzas(): BelongsToMany
    {
        return $this->belongsToMany(Cobranza::class, 'cobranza_pedido')
            ->withPivot('monto_imputado')
            ->withTimestamps();
    }

    public function customerPayments(): BelongsToMany
    {
        return $this->belongsToMany(CustomerPayment::class, 'customer_payment_order')
            ->withPivot('amount')
            ->withTimestamps();
    }

    /** @param \Illuminate\Database\Eloquent\Builder<static> $query */
    public function scopeByDateRange($query, string $from, string $to): \Illuminate\Database\Eloquent\Builder
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    /** @param \Illuminate\Database\Eloquent\Builder<static> $query */
    public function scopeByStatus($query, OrderStatus $status): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('status', $status);
    }
}
