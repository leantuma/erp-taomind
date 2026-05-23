<?php

use App\Http\Controllers\Api\V1\CobranzaController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\FacturaController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PedidoController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Named api.v1.products.* so web routes keep products.* (Blade links).
        Route::apiResource('products', ProductController::class);
        Route::apiResource('customers', CustomerController::class)->only(['index', 'show']);
        Route::apiResource('orders', OrderController::class)->only(['index', 'show']);

        // Pedidos y Ventas
        Route::post('presupuestos', [PedidoController::class, 'store'])->name('presupuestos.store');
        Route::put('presupuestos/{pedido}', [PedidoController::class, 'update'])->name('presupuestos.update');
        Route::post('pedidos/{pedido}/confirmar', [PedidoController::class, 'confirmar'])->name('pedidos.confirmar');
        Route::post('pedidos/{pedido}/despachar', [PedidoController::class, 'despachar'])->name('pedidos.despachar');
        Route::post('pedidos/{pedido}/cobros', [PedidoController::class, 'storeCobro'])->name('pedidos.cobros.store');
        Route::post('pedidos/{pedido}/facturas', [FacturaController::class, 'store'])->name('pedidos.facturas.store');
        Route::post('pedidos/{pedido}/anular', [PedidoController::class, 'anular'])->name('pedidos.anular');
        Route::get('pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
        Route::get('pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
        Route::post('cobranzas', [CobranzaController::class, 'store'])->name('cobranzas.store');
        Route::get('clientes/{cliente}/cuenta-corriente', [CobranzaController::class, 'cuentaCorriente'])->name('clientes.cuenta-corriente');
    });
});
