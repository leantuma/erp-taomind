<?php

namespace Tests\Feature\Pedidos;

use App\Enums\OrderStatus;
use App\Events\CobroRegistrado;
use App\Events\PedidoCobrado;
use App\Models\Customer;
use App\Models\MedioDePago;
use App\Models\Order;
use App\Services\RegistrarCobroService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RegistrarCobroTest extends TestCase
{
    use RefreshDatabase;

    private function pedidoPendiente(string $saldo = '1000.00'): array
    {
        $customer = Customer::factory()->create(['balance' => $saldo]);
        $pedido = Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pendiente,
            'total' => $saldo,
            'saldo' => $saldo,
        ]);

        return [$pedido, $customer, MedioDePago::factory()->create()];
    }

    public function test_cobro_reduce_saldo_y_balance_del_cliente(): void
    {
        Event::fake();

        [$pedido, $customer, $medio] = $this->pedidoPendiente('1000.00');

        app(RegistrarCobroService::class)->execute($pedido, '300.00', $medio->id, '2026-04-28');

        $pedido->refresh();
        $customer->refresh();

        $this->assertSame('700.00', (string) $pedido->saldo);
        $this->assertSame('700.00', (string) $customer->balance);
        $this->assertSame(OrderStatus::Pendiente, $pedido->status);

        $this->assertDatabaseCount('cobros', 1);
        Event::assertDispatched(CobroRegistrado::class);
        Event::assertNotDispatched(PedidoCobrado::class);
    }

    public function test_cobro_total_transiciona_a_cobrado(): void
    {
        Event::fake();

        [$pedido, $customer, $medio] = $this->pedidoPendiente('500.00');

        app(RegistrarCobroService::class)->execute($pedido, '500.00', $medio->id, '2026-04-28');

        $pedido->refresh();
        $customer->refresh();

        $this->assertSame('0.00', (string) $pedido->saldo);
        $this->assertSame('0.00', (string) $customer->balance);
        $this->assertSame(OrderStatus::Cobrado, $pedido->status);

        Event::assertDispatched(CobroRegistrado::class);
        Event::assertDispatched(PedidoCobrado::class);
    }

    public function test_cobro_superior_al_saldo_lanza_excepcion(): void
    {
        [$pedido, , $medio] = $this->pedidoPendiente('200.00');

        $this->expectException(\InvalidArgumentException::class);
        app(RegistrarCobroService::class)->execute($pedido, '201.00', $medio->id, '2026-04-28');
    }

    public function test_cobro_con_monto_cero_lanza_excepcion(): void
    {
        [$pedido, , $medio] = $this->pedidoPendiente('200.00');

        $this->expectException(\InvalidArgumentException::class);
        app(RegistrarCobroService::class)->execute($pedido, '0.00', $medio->id, '2026-04-28');
    }

    public function test_pedido_cobrado_sin_factura_es_valido(): void
    {
        [$pedido, $customer, $medio] = $this->pedidoPendiente('800.00');

        app(RegistrarCobroService::class)->execute($pedido, '800.00', $medio->id, '2026-04-28');

        $pedido->refresh();
        $this->assertSame(OrderStatus::Cobrado, $pedido->status);
        $this->assertDatabaseCount('facturas', 0);
    }
}
