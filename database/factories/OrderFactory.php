<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'seller_id' => Seller::factory(),
            'order_number' => 'SO-'.fake()->unique()->numerify('########'),
            'status' => OrderStatus::Presupuesto,
            'payment_method' => null,
            'payment_status' => PaymentStatus::Pending,
            'is_credit' => false,
            'subtotal' => 0,
            'tax' => 0,
            'discount' => 0,
            'total' => 0,
            'saldo' => 0,
            'notes' => null,
        ];
    }
}
