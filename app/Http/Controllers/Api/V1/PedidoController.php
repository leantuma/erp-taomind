<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\OrderStatus;
use App\Events\PresupuestoCreado;
use App\Http\Controllers\Controller;
use App\Http\Requests\ConfirmarPedidoRequest;
use App\Http\Requests\DespacharPedidoRequest;
use App\Http\Requests\StoreCobroRequest;
use App\Http\Requests\StorePresupuestoRequest;
use App\Http\Requests\UpdatePresupuestoRequest;
use App\Http\Resources\CobroResource;
use App\Http\Resources\PedidoResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\AnularPedidoService;
use App\Services\ConfirmarPedidoService;
use App\Services\DespacharPedidoService;
use App\Services\RegistrarCobroService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function __construct(
        private readonly ConfirmarPedidoService $confirmarPedidoService,
        private readonly DespacharPedidoService $despacharPedidoService,
        private readonly RegistrarCobroService $registrarCobroService,
        private readonly AnularPedidoService $anularPedidoService,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $query = Order::query()->with(['customer', 'sucursal'])->latest();

        if (request()->filled('estado')) {
            $query->byStatus(OrderStatus::from(request('estado')));
        }

        if (request()->filled('customer_id')) {
            $query->where('customer_id', request('customer_id'));
        }

        if (request()->filled('sucursal_id')) {
            $query->where('sucursal_id', request('sucursal_id'));
        }

        if (request()->filled('desde') && request()->filled('hasta')) {
            $query->byDateRange(request('desde'), request('hasta'));
        }

        return PedidoResource::collection($query->paginate(50));
    }

    public function show(Order $pedido): PedidoResource
    {
        return new PedidoResource(
            $pedido->load(['customer', 'seller', 'sucursal', 'items.product', 'cobros', 'facturas'])
        );
    }

    public function store(StorePresupuestoRequest $request): PedidoResource
    {
        $data = $request->validated();

        $pedido = DB::transaction(function () use ($data): Order {
            $total = array_reduce(
                $data['items'],
                fn (string $carry, array $item) => bcadd($carry, bcmul((string) $item['quantity'], (string) $item['unit_price'], 2), 2),
                '0.00'
            );

            $pedido = Order::create([
                'customer_id' => $data['customer_id'],
                'seller_id' => $data['seller_id'] ?? null,
                'sucursal_id' => $data['sucursal_id'] ?? null,
                'order_number' => 'PED-'.strtoupper(uniqid()),
                'status' => OrderStatus::Presupuesto,
                'total' => $total,
                'saldo' => '0.00',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                OrderItem::create([
                    'order_id' => $pedido->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => bcmul((string) $item['quantity'], (string) $item['unit_price'], 2),
                ]);
            }

            PresupuestoCreado::dispatch($pedido);

            return $pedido;
        });

        return new PedidoResource($pedido->load('items'));
    }

    public function update(UpdatePresupuestoRequest $request, Order $pedido): PedidoResource
    {
        abort_if($pedido->status !== OrderStatus::Presupuesto, Response::HTTP_UNPROCESSABLE_ENTITY, 'Solo se puede editar un presupuesto.');

        $data = $request->validated();

        DB::transaction(function () use ($data, $pedido): void {
            if (isset($data['items'])) {
                $pedido->items()->delete();

                $total = array_reduce(
                    $data['items'],
                    fn (string $carry, array $item) => bcadd($carry, bcmul((string) $item['quantity'], (string) $item['unit_price'], 2), 2),
                    '0.00'
                );

                foreach ($data['items'] as $item) {
                    OrderItem::create([
                        'order_id' => $pedido->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => bcmul((string) $item['quantity'], (string) $item['unit_price'], 2),
                    ]);
                }

                $pedido->update(['total' => $total]);
            }

            $pedido->update(collect($data)->except('items')->toArray());
        });

        return new PedidoResource($pedido->fresh()->load('items'));
    }

    public function confirmar(ConfirmarPedidoRequest $request, Order $pedido): PedidoResource
    {
        $data = $request->validated();

        $cobros = array_map(
            fn (array $c) => ['monto' => (string) $c['monto'], 'medio_pago_id' => $c['medio_pago_id'], 'fecha' => $c['fecha'], 'notas' => $c['notas'] ?? null],
            $data['cobros'] ?? []
        );

        $pedido = $this->confirmarPedidoService->execute($pedido, $cobros);

        return new PedidoResource($pedido);
    }

    public function despachar(DespacharPedidoRequest $request, Order $pedido): PedidoResource
    {
        $data = $request->validated();

        $cobros = array_map(
            fn (array $c) => ['monto' => (string) $c['monto'], 'medio_pago_id' => $c['medio_pago_id'], 'fecha' => $c['fecha'], 'notas' => $c['notas'] ?? null],
            $data['cobros'] ?? []
        );

        $pedido = $this->despacharPedidoService->execute($pedido, $cobros);

        return new PedidoResource($pedido);
    }

    public function storeCobro(StoreCobroRequest $request, Order $pedido): CobroResource
    {
        $data = $request->validated();

        $cobro = $this->registrarCobroService->execute(
            $pedido,
            (string) $data['monto'],
            $data['medio_pago_id'],
            $data['fecha'],
            $data['notas'] ?? null,
        );

        return new CobroResource($cobro);
    }

    public function anular(Order $pedido): PedidoResource
    {
        $pedido = $this->anularPedidoService->execute($pedido);

        return new PedidoResource($pedido);
    }
}
