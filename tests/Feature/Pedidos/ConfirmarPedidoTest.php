<?php

namespace Tests\Feature\Pedidos;

use App\Enums\MovimientoCCtipo;
use App\Enums\OrderStatus;
use App\Events\PedidoCobrado;
use App\Events\PedidoConfirmado;
use App\Models\Customer;
use App\Models\MedioDePago;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\ConfirmarPedidoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ConfirmarPedidoTest extends TestCase
{
    use RefreshDatabase;

    private function crearPedidoConItems(Customer $customer, array $items): Order
    {
        $total = '0.00';
        foreach ($items as $item) {
            $total = bcadd($total, bcmul((string) $item['quantity'], (string) $item['unit_price'], 2), 2);
        }

        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Presupuesto,
            'total' => $total,
            'saldo' => '0.00',
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $pedido->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => bcmul((string) $item['quantity'], (string) $item['unit_price'], 2),
            ]);
        }

        return $pedido;
    }

    public function test_confirmar_sin_cobro_queda_pendiente_con_saldo_y_deuda(): void
    {
        Event::fake();

        $product = Product::factory()->create(['stock' => '10.0000', 'stock_reservado' => '0.0000', 'sale_price' => 100]);
        $customer = Customer::factory()->create(['balance' => '0.00']);

        $pedido = $this->crearPedidoConItems($customer, [
            ['product_id' => $product->id, 'quantity' => '2', 'unit_price' => '100.00'],
        ]);

        $result = app(ConfirmarPedidoService::class)->execute($pedido);

        $this->assertSame(OrderStatus::Pendiente, $result->status);
        $this->assertSame('200.00', (string) $result->saldo);

        $product->refresh();
        $this->assertSame('2.0000', (string) $product->stock_reservado);

        $customer->refresh();
        $this->assertSame('200.00', (string) $customer->balance);

        $this->assertDatabaseHas('customer_account_movements', [
            'customer_id' => $customer->id,
            'type' => MovimientoCCtipo::Debe->value,
            'amount' => '200.00',
        ]);

        Event::assertDispatched(PedidoConfirmado::class);
        Event::assertNotDispatched(PedidoCobrado::class);
    }

    public function test_confirmar_con_cobro_total_queda_cobrado_y_saldo_cero(): void
    {
        Event::fake();

        $product = Product::factory()->create(['stock' => '10.0000', 'stock_reservado' => '0.0000', 'sale_price' => 100]);
        $customer = Customer::factory()->create(['balance' => '0.00']);
        $medio = MedioDePago::factory()->create();

        $pedido = $this->crearPedidoConItems($customer, [
            ['product_id' => $product->id, 'quantity' => '2', 'unit_price' => '100.00'],
        ]);

        $result = app(ConfirmarPedidoService::class)->execute($pedido, [
            ['monto' => '200.00', 'medio_pago_id' => $medio->id, 'fecha' => '2026-04-28'],
        ]);

        $this->assertSame(OrderStatus::Cobrado, $result->status);
        $this->assertSame('0.00', (string) $result->saldo);

        $customer->refresh();
        $this->assertSame('0.00', (string) $customer->balance);

        $this->assertDatabaseCount('cobros', 1);

        Event::assertDispatched(PedidoCobrado::class);
        Event::assertDispatched(PedidoConfirmado::class);
    }

    public function test_confirmar_con_cobro_parcial_queda_pendiente_con_saldo_reducido(): void
    {
        Event::fake();

        $product = Product::factory()->create(['stock' => '5.0000', 'stock_reservado' => '0.0000', 'sale_price' => 200]);
        $customer = Customer::factory()->create(['balance' => '0.00']);
        $medio = MedioDePago::factory()->create();

        $pedido = $this->crearPedidoConItems($customer, [
            ['product_id' => $product->id, 'quantity' => '3', 'unit_price' => '200.00'],
        ]);

        $result = app(ConfirmarPedidoService::class)->execute($pedido, [
            ['monto' => '200.00', 'medio_pago_id' => $medio->id, 'fecha' => '2026-04-28'],
        ]);

        $this->assertSame(OrderStatus::Pendiente, $result->status);
        $this->assertSame('400.00', (string) $result->saldo);

        $customer->refresh();
        $this->assertSame('400.00', (string) $customer->balance);

        Event::assertDispatched(PedidoConfirmado::class);
        Event::assertNotDispatched(PedidoCobrado::class);
    }

    public function test_confirmar_lanza_excepcion_si_no_es_presupuesto(): void
    {
        $customer = Customer::factory()->create(['balance' => '0.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pendiente,
            'total' => '100.00',
            'saldo' => '100.00',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        app(ConfirmarPedidoService::class)->execute($pedido);
    }
}
