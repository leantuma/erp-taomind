<?php

namespace Database\Factories;

use App\Enums\PurchaseOrderStatus;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PurchaseOrder>
 */
class PurchaseOrderFactory extends Factory
{
    protected $model = PurchaseOrder::class;

    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'order_number' => 'PO-'.fake()->unique()->numerify('########'),
            'status' => PurchaseOrderStatus::Pending,
            'subtotal' => 0,
            'tax' => 0,
            'total' => 0,
            'expected_date' => now()->addWeek(),
            'is_credit' => true,
            'notes' => null,
        ];
    }
}
