<?php

namespace Tests\Feature\Pedidos;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresupuestoTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_presupuesto_no_genera_deuda_ni_reserva_stock(): void
    {
        $product = Product::factory()->create(['stock' => '10.0000', 'stock_reservado' => '0.0000', 'sale_price' => 100]);
        $customer = Customer::factory()->create(['balance' => '0.00']);

        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Presupuesto,
            'total' => '200.00',
            'saldo' => '0.00',
        ]);
        OrderItem::create([
            'order_id' => $pedido->id,
            'product_id' => $product->id,
            'quantity' => '2.0000',
            'unit_price' => '100.00',
            'subtotal' => '200.00',
        ]);

        $product->refresh();
        $customer->refresh();

        $this->assertSame('0.0000', (string) $product->stock_reservado);
        $this->assertSame('0.00', (string) $customer->balance);
        $this->assertSame(OrderStatus::Presupuesto, $pedido->fresh()->status);
    }

    public function test_editar_presupuesto_no_genera_movimientos(): void
    {
        $customer = Customer::factory()->create(['balance' => '0.00']);

        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Presupuesto,
            'total' => '200.00',
            'saldo' => '0.00',
            'notes' => 'nota original',
        ]);

        $pedido->update(['notes' => 'nota editada', 'total' => '300.00']);

        $customer->refresh();

        $this->assertSame('0.00', (string) $customer->balance);
        $this->assertSame('nota editada', $pedido->fresh()->notes);
        $this->assertDatabaseCount('customer_account_movements', 0);
    }
}
