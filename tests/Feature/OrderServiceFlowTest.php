<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Seller;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderServiceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_confirm_order_adjusts_stock_and_credit_balance(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
            'sale_price' => 100,
        ]);

        $customer = Customer::factory()->create(['balance' => 0]);
        $seller = Seller::factory()->create();

        $service = app(OrderService::class);

        $order = $service->createOrder(
            $customer,
            $seller,
            [
                ['product_id' => $product->id, 'quantity' => '2', 'unit_price' => '100'],
            ],
            'credit',
            true,
            null
        );

        $this->assertSame(OrderStatus::Presupuesto, $order->status);

        $service->confirmOrder($order->fresh());

        $product->refresh();
        $customer->refresh();

        $this->assertSame('8.0000', (string) $product->stock);
        $this->assertSame('200.00', (string) $customer->balance);
    }
}
