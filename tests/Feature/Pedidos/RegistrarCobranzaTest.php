<?php

namespace Tests\Feature\Pedidos;

use App\Enums\OrderStatus;
use App\Events\CobranzaRegistrada;
use App\Events\PedidoCobrado;
use App\Models\Customer;
use App\Models\MedioDePago;
use App\Models\Order;
use App\Services\RegistrarCobranzaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class RegistrarCobranzaTest extends TestCase
{
    use RefreshDatabase;

    private function pedidoPendiente(Customer $customer, string $saldo): Order
    {
        return Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => OrderStatus::Pendiente,
            'total' => $saldo,
            'saldo' => $saldo,
        ]);
    }

    public function test_cobranza_posterior_cancela_saldo_y_pedido_pasa_a_cobrado(): void
    {
        Event::fake();

        $customer = Customer::factory()->create(['balance' => '1000.00']);
        $pedido = $this->pedidoPendiente($customer, '1000.00');
        $medio = MedioDePago::factory()->create();

        app(RegistrarCobranzaService::class)->execute(
            $customer->id,
            '1000.00',
            $medio->id,
            '2026-04-28',
            [['order_id' => $pedido->id, 'monto' => '1000.00']]
        );

        $pedido->refresh();
        $customer->refresh();

        $this->assertSame(OrderStatus::Cobrado, $pedido->status);
        $this->assertSame('0.00', (string) $pedido->saldo);
        $this->assertSame('0.00', (string) $customer->balance);

        Event::assertDispatched(CobranzaRegistrada::class);
        Event::assertDispatched(PedidoCobrado::class);
    }

    public function test_cobranza_imputada_a_multiples_pedidos(): void
    {
        Event::fake();

        $customer = Customer::factory()->create(['balance' => '700.00']);
        $pedido1 = $this->pedidoPendiente($customer, '400.00');
        $pedido2 = $this->pedidoPendiente($customer, '300.00');
        $medio = MedioDePago::factory()->create();

        app(RegistrarCobranzaService::class)->execute(
            $customer->id,
            '700.00',
            $medio->id,
            '2026-04-28',
            [
                ['order_id' => $pedido1->id, 'monto' => '400.00'],
                ['order_id' => $pedido2->id, 'monto' => '300.00'],
            ]
        );

        $pedido1->refresh();
        $pedido2->refresh();
        $customer->refresh();

        $this->assertSame(OrderStatus::Cobrado, $pedido1->status);
        $this->assertSame(OrderStatus::Cobrado, $pedido2->status);
        $this->assertSame('0.00', (string) $customer->balance);

        $this->assertDatabaseHas('cobranza_pedido', ['order_id' => $pedido1->id, 'monto_imputado' => '400.00']);
        $this->assertDatabaseHas('cobranza_pedido', ['order_id' => $pedido2->id, 'monto_imputado' => '300.00']);

        $this->assertDispatched(PedidoCobrado::class, 2);
    }

    public function test_cobranza_con_suma_incorrecta_lanza_excepcion(): void
    {
        $customer = Customer::factory()->create(['balance' => '500.00']);
        $pedido = $this->pedidoPendiente($customer, '500.00');
        $medio = MedioDePago::factory()->create();

        $this->expectException(\InvalidArgumentException::class);

        app(RegistrarCobranzaService::class)->execute(
            $customer->id,
            '500.00',
            $medio->id,
            '2026-04-28',
            [['order_id' => $pedido->id, 'monto' => '400.00']]
        );
    }

    public function test_cobranza_con_pedido_de_otro_cliente_lanza_excepcion(): void
    {
        $customer1 = Customer::factory()->create(['balance' => '300.00']);
        $customer2 = Customer::factory()->create(['balance' => '0.00']);
        $pedidoAjeno = $this->pedidoPendiente($customer2, '300.00');
        $medio = MedioDePago::factory()->create();

        $this->expectException(\InvalidArgumentException::class);

        app(RegistrarCobranzaService::class)->execute(
            $customer1->id,
            '300.00',
            $medio->id,
            '2026-04-28',
            [['order_id' => $pedidoAjeno->id, 'monto' => '300.00']]
        );
    }

    private function assertDispatched(string $eventClass, int $times): void
    {
        Event::assertDispatched($eventClass, $times);
    }
}
