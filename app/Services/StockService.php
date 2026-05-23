<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function increaseStock(
        Product $product,
        string|float $quantity,
        StockMovementType $type,
        ?Model $reference = null,
        ?string $notes = null
    ): StockMovement {
        return DB::transaction(function () use ($product, $quantity, $type, $reference, $notes): StockMovement {
            $product->refresh();
            $qty = (string) $quantity;
            $before = (string) $product->stock;
            $after = bcadd($before, $qty, 4);

            $product->update(['stock' => $after]);

            return StockMovement::query()->create([
                'product_id' => $product->id,
                'type' => $type,
                'quantity' => $qty,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => $reference ? $reference->getMorphClass() : null,
                'reference_id' => $reference?->getKey(),
                'notes' => $notes,
            ]);
        });
    }

    public function decreaseStock(
        Product $product,
        string|float $quantity,
        StockMovementType $type,
        ?Model $reference = null,
        ?string $notes = null
    ): StockMovement {
        return DB::transaction(function () use ($product, $quantity, $type, $reference, $notes): StockMovement {
            $product->refresh();
            $qty = (string) $quantity;
            $before = (string) $product->stock;

            if (bccomp($before, $qty, 4) < 0) {
                throw new \InvalidArgumentException(__('Insufficient stock for :product', ['product' => $product->name]));
            }

            $after = bcsub($before, $qty, 4);

            $product->update(['stock' => $after]);

            return StockMovement::query()->create([
                'product_id' => $product->id,
                'type' => $type,
                'quantity' => $qty,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => $reference ? $reference->getMorphClass() : null,
                'reference_id' => $reference?->getKey(),
                'notes' => $notes,
            ]);
        });
    }

    public function adjustStock(Product $product, string|float $quantityDelta, ?string $notes = null): StockMovement
    {
        $delta = (string) $quantityDelta;

        if (bccomp($delta, '0', 4) === 0) {
            throw new \InvalidArgumentException(__('Adjustment quantity cannot be zero.'));
        }

        if (bccomp($delta, '0', 4) > 0) {
            return $this->increaseStock($product, $delta, StockMovementType::Adjustment, null, $notes);
        }

        $positive = ltrim($delta, '-');

        return $this->decreaseStock($product, $positive, StockMovementType::Adjustment, null, $notes);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, StockMovement>
     */
    public function getMovements(Product $product)
    {
        return $product->stockMovements()->latest()->get();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, Product>
     */
    public function getLowStockProducts()
    {
        return Product::query()->active()->lowStock()->orderBy('name')->get();
    }
}
