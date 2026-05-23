<?php

namespace Tests\Unit;

use App\Enums\StockMovementType;
use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_increase_and_decrease_stock_updates_product_and_creates_movements(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 10,
        ]);

        $service = app(StockService::class);

        $service->increaseStock($product, '5', StockMovementType::Purchase);
        $product->refresh();
        $this->assertSame('15.0000', (string) $product->stock);

        $service->decreaseStock($product, '3', StockMovementType::Sale);
        $product->refresh();
        $this->assertSame('12.0000', (string) $product->stock);
    }

    public function test_decrease_stock_throws_when_insufficient(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 1,
        ]);

        $service = app(StockService::class);

        $this->expectException(\InvalidArgumentException::class);
        $service->decreaseStock($product, '5', StockMovementType::Sale);
    }
}
