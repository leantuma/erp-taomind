<?php

namespace Tests\Feature\Pedidos;

use App\Enums\OrderStatus;
use App\Events\FacturaEmitida;
use App\Models\Customer;
use App\Models\MedioDePago;
use App\Models\Order;
use App\Services\EmitirFacturaService;
use App\Services\RegistrarCobroService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class EmitirFacturaTest extends TestCase
{
    use RefreshDatabase;

    private function facturaData(Customer $customer, string $monto = '500.00', ?Order $pedido = null): array
    {
        return [
            'customer_id' => $customer->id,
            'tipo' => 'B',
            'monto' => $monto,
            'fecha_emision' => '2026-04-28',
        ];
    }

    public function test_emitir_factura_no_afecta_saldo_del_pedido(): void
    {
        Event::fake();

        $customer = Customer::factory()->create(['balance' => '500.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pendiente,
            'total' => '500.00',
            'saldo' => '500.00',
        ]);

        app(EmitirFacturaService::class)->execute($this->facturaData($customer, '500.00'), $pedido);

        $pedido->refresh();
        $this->assertSame('500.00', (string) $pedido->saldo);
        $this->assertSame(OrderStatus::Pendiente, $pedido->status);

        $this->assertDatabaseCount('facturas', 1);
        Event::assertDispatched(FacturaEmitida::class);
    }

    public function test_dos_facturas_mismo_pedido_son_validas(): void
    {
        Event::fake();

        $customer = Customer::factory()->create(['balance' => '1000.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pendiente,
            'total' => '1000.00',
            'saldo' => '1000.00',
        ]);

        app(EmitirFacturaService::class)->execute($this->facturaData($customer, '600.00'), $pedido);
        app(EmitirFacturaService::class)->execute($this->facturaData($customer, '700.00'), $pedido);

        $pedido->refresh();
        $this->assertSame('1000.00', (string) $pedido->saldo);
        $this->assertDatabaseCount('facturas', 2);
    }

    public function test_factura_por_monto_distinto_al_pedido_es_valida(): void
    {
        Event::fake();

        $customer = Customer::factory()->create(['balance' => '800.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pendiente,
            'total' => '800.00',
            'saldo' => '800.00',
        ]);

        app(EmitirFacturaService::class)->execute($this->facturaData($customer, '999.99'), $pedido);

        $pedido->refresh();
        $this->assertSame('800.00', (string) $pedido->saldo);
        $this->assertDatabaseHas('facturas', ['monto' => '999.99']);
    }

    public function test_factura_sin_pedido_asociado_es_valida(): void
    {
        Event::fake();

        $customer = Customer::factory()->create(['balance' => '0.00']);

        $factura = app(EmitirFacturaService::class)->execute($this->facturaData($customer, '250.00'));

        $this->assertNull($factura->order_id);
        $this->assertDatabaseCount('facturas', 1);
    }

    public function test_pedido_cobrado_sin_factura_es_valido(): void
    {
        $customer = Customer::factory()->create(['balance' => '300.00']);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pendiente,
            'total' => '300.00',
            'saldo' => '300.00',
        ]);
        $medio = MedioDePago::factory()->create();

        app(RegistrarCobroService::class)->execute($pedido, '300.00', $medio->id, '2026-04-28');

        $pedido->refresh();
        $this->assertSame(OrderStatus::Cobrado, $pedido->status);
        $this->assertDatabaseCount('facturas', 0);
    }
}
