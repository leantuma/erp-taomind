<?php

namespace Tests\Feature\Pedidos;

use App\Enums\OrderStatus;
use App\Enums\StockMovementType;
use App\Events\PedidoCobrado;
use App\Events\PedidoDespachado;
use App\Models\Customer;
use App\Models\MedioDePago;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\ConfirmarPedidoService;
use App\Services\DespacharPedidoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class DespacharPedidoTest extends TestCase
{
    use RefreshDatabase;

    private function prepararPedidoPendiente(string $stockInicial = '10.0000'): array
    {
        $product = Product::factory()->create([
            'stock' => $stockInicial,
            'stock_reservado' => '0.0000',
            'sale_price' => 150,
        ]);
        $customer = Customer::factory()->create(['balance' => '0.00']);

        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Presupuesto,
            'total' => '450.00',
            'saldo' => '0.00',
        ]);
        OrderItem::create([
            'order_id' => $pedido->id,
            'product_id' => $product->id,
            'quantity' => '3.0000',
            'unit_price' => '150.00',
            'subtotal' => '450.00',
        ]);

        Event::fake();
        app(ConfirmarPedidoService::class)->execute($pedido);
        Event::clearResolvedInstances();

        return [$pedido->fresh(), $product, $customer];
    }

    public function test_despachar_descuenta_stock_real_y_libera_reserva(): void
    {
        Event::fake();

        [$pedido, $product, $customer] = $this->prepararPedidoPendiente();

        $result = app(DespacharPedidoService::class)->execute($pedido);

        $this->assertSame(OrderStatus::Despachado, $result->status);

        $product->refresh();
        $this->assertSame('7.0000', (string) $product->stock);
        $this->assertSame('0.0000', (string) $product->stock_reservado);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => StockMovementType::Sale->value,
            'quantity' => '3.0000',
        ]);

        Event::assertDispatched(PedidoDespachado::class);
    }

    public function test_despachar_con_cobro_aplica_pago(): void
    {
        Event::fake();

        [$pedido, $product, $customer] = $this->prepararPedidoPendiente();
        $medio = MedioDePago::factory()->create();

        $result = app(DespacharPedidoService::class)->execute($pedido, [
            ['monto' => '450.00', 'medio_pago_id' => $medio->id, 'fecha' => '2026-04-28'],
        ]);

        $this->assertSame(OrderStatus::Cobrado, $result->status);
        $this->assertSame('0.00', (string) $result->saldo);

        Event::assertDispatched(PedidoCobrado::class);
        Event::assertDispatched(PedidoDespachado::class);
    }

    public function test_despachar_lanza_excepcion_si_no_es_pendiente(): void
    {
        $customer = Customer::factory()->create(['balance' => '0.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Presupuesto,
            'total' => '100.00',
            'saldo' => '0.00',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        app(DespacharPedidoService::class)->execute($pedido);
    }

    public function test_despachar_lanza_excepcion_si_stock_insuficiente(): void
    {
        $product = Product::factory()->create(['stock' => '1.0000', 'stock_reservado' => '0.0000', 'sale_price' => 100]);
        $customer = Customer::factory()->create(['balance' => '0.00']);

        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pendiente,
            'total' => '500.00',
            'saldo' => '500.00',
        ]);
        OrderItem::create([
            'order_id' => $pedido->id,
            'product_id' => $product->id,
            'quantity' => '5.0000',
            'unit_price' => '100.00',
            'subtotal' => '500.00',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        app(DespacharPedidoService::class)->execute($pedido);
    }
}
