<?php

namespace Tests\Feature\Pedidos;

use App\Enums\MovimientoCCtipo;
use App\Enums\OrderStatus;
use App\Events\PedidoAnulado;
use App\Models\Customer;
use App\Models\MedioDePago;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\AnularPedidoService;
use App\Services\ConfirmarPedidoService;
use App\Services\DespacharPedidoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class AnularPedidoTest extends TestCase
{
    use RefreshDatabase;

    private function crearPedidoConItem(Customer $customer, Product $product, string $qty = '2.0000'): Order
    {
        $total = bcmul((string) $product->sale_price, $qty, 2);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Presupuesto,
            'total' => $total,
            'saldo' => '0.00',
        ]);
        OrderItem::create([
            'order_id' => $pedido->id,
            'product_id' => $product->id,
            'quantity' => $qty,
            'unit_price' => (string) $product->sale_price,
            'subtotal' => $total,
        ]);

        return $pedido;
    }

    public function test_anular_pedido_despachado_devuelve_stock_y_revierte_cta_cte(): void
    {
        Event::fake();

        $product = Product::factory()->create(['stock' => '10.0000', 'stock_reservado' => '0.0000', 'sale_price' => 300]);
        $customer = Customer::factory()->create(['balance' => '0.00']);

        $pedido = $this->crearPedidoConItem($customer, $product);

        app(ConfirmarPedidoService::class)->execute($pedido);
        app(DespacharPedidoService::class)->execute($pedido->fresh());

        $product->refresh();
        $this->assertSame('8.0000', (string) $product->stock);

        $customer->refresh();
        $this->assertSame('600.00', (string) $customer->balance);

        app(AnularPedidoService::class)->execute($pedido->fresh());

        $product->refresh();
        $customer->refresh();
        $pedido->refresh();

        $this->assertSame('10.0000', (string) $product->stock);
        $this->assertSame('0.00', (string) $customer->balance);
        $this->assertSame(OrderStatus::Anulado, $pedido->status);

        $this->assertDatabaseHas('customer_account_movements', [
            'customer_id' => $customer->id,
            'type' => MovimientoCCtipo::Haber->value,
            'amount' => '600.00',
        ]);

        Event::assertDispatched(PedidoAnulado::class);
    }

    public function test_anular_pedido_pendiente_libera_reserva_y_revierte_cta_cte(): void
    {
        Event::fake();

        $product = Product::factory()->create(['stock' => '5.0000', 'stock_reservado' => '0.0000', 'sale_price' => 100]);
        $customer = Customer::factory()->create(['balance' => '0.00']);

        $pedido = $this->crearPedidoConItem($customer, $product);
        app(ConfirmarPedidoService::class)->execute($pedido);

        $product->refresh();
        $this->assertSame('2.0000', (string) $product->stock_reservado);

        app(AnularPedidoService::class)->execute($pedido->fresh());

        $product->refresh();
        $customer->refresh();

        $this->assertSame('0.0000', (string) $product->stock_reservado);
        $this->assertSame('0.00', (string) $customer->balance);
        $this->assertSame(OrderStatus::Anulado, $pedido->fresh()->status);

        Event::assertDispatched(PedidoAnulado::class);
    }

    public function test_anular_ya_anulado_lanza_excepcion(): void
    {
        $customer = Customer::factory()->create(['balance' => '0.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Anulado,
            'total' => '100.00',
            'saldo' => '0.00',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        app(AnularPedidoService::class)->execute($pedido);
    }

    public function test_anular_cobrado_lanza_excepcion(): void
    {
        $customer = Customer::factory()->create(['balance' => '0.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Cobrado,
            'total' => '100.00',
            'saldo' => '0.00',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        app(AnularPedidoService::class)->execute($pedido);
    }

    public function test_no_se_puede_transicionar_despachado_a_pendiente(): void
    {
        $customer = Customer::factory()->create(['balance' => '500.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Despachado,
            'total' => '500.00',
            'saldo' => '500.00',
        ]);

        // Intentar pasar directamente a Pendiente
        $this->expectException(\InvalidArgumentException::class);

        app(ConfirmarPedidoService::class)->execute($pedido);
    }
}
