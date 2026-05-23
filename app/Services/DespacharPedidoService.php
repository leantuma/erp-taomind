<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\StockMovementType;
use App\Events\PedidoDespachado;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class DespacharPedidoService
{
    public function __construct(private readonly RegistrarCobroService $registrarCobroService) {}

    /**
     * @param  array<int, array{monto: string, medio_pago_id: int, fecha: string, notas?: string|null}>  $cobros
     */
    public function execute(Order $pedido, array $cobros = []): Order
    {
        return DB::transaction(function () use ($pedido, $cobros): Order {
            if ($pedido->status !== OrderStatus::Pendiente) {
                throw new \InvalidArgumentException('Solo se puede despachar un pedido en estado Pendiente.');
            }

            $pedido->load('items');

            foreach ($pedido->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item->product_id);

                if (bccomp((string) $item->quantity, (string) $product->stock, 4) > 0) {
                    throw new \InvalidArgumentException(
                        'Stock insuficiente para el producto: '.$product->name
                    );
                }

                $stockAntes = (string) $product->stock;
                $nuevoStock = bcsub($stockAntes, (string) $item->quantity, 4);
                $nuevoReservado = bcsub((string) $product->stock_reservado, (string) $item->quantity, 4);
                // Clamp reservado a 0 si quedó negativo por inconsistencia
                if (bccomp($nuevoReservado, '0', 4) < 0) {
                    $nuevoReservado = '0.0000';
                }

                $product->update([
                    'stock' => $nuevoStock,
                    'stock_reservado' => $nuevoReservado,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => StockMovementType::Sale,
                    'quantity' => (string) $item->quantity,
                    'stock_before' => $stockAntes,
                    'stock_after' => $nuevoStock,
                    'reference_type' => $pedido->getMorphClass(),
                    'reference_id' => $pedido->id,
                    'notes' => 'Despacho pedido '.$pedido->order_number,
                ]);
            }

            $pedido->update(['status' => OrderStatus::Despachado]);

            foreach ($cobros as $cobroData) {
                $pedido->refresh();
                $this->registrarCobroService->execute(
                    $pedido,
                    $cobroData['monto'],
                    $cobroData['medio_pago_id'],
                    $cobroData['fecha'],
                    $cobroData['notas'] ?? null,
                );
            }

            $pedido->refresh();
            PedidoDespachado::dispatch($pedido);

            return $pedido;
        });
    }
}
