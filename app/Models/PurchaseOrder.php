<?php

namespace App\Models;

use App\Enums\InvoiceType;
use App\Enums\PurchaseOrderStatus;
use Database\Factories\PurchaseOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    /** @use HasFactory<PurchaseOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'order_number',
        'invoice_type',
        'invoice_number',
        'status',
        'subtotal',
        'tax',
        'iva_amount',
        'net_amount',
        'total',
        'expected_date',
        'is_credit',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => PurchaseOrderStatus::class,
            'invoice_type' => InvoiceType::class,
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'iva_amount' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'expected_date' => 'date',
            'is_credit' => 'boolean',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function goodsReceipts(): HasMany
    {
        return $this->hasMany(GoodsReceipt::class);
    }

    public function supplierPayments(): BelongsToMany
    {
        return $this->belongsToMany(SupplierPayment::class, 'supplier_payment_purchase_order')
            ->withPivot('amount')
            ->withTimestamps();
    }
}
