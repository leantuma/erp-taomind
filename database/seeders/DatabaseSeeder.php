<?php

namespace Database\Seeders;

use App\Enums\CustomerType;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Customer;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
            ]
        );

        $sellerUser = User::query()->updateOrCreate(
            ['email' => 'seller@example.com'],
            [
                'name' => 'Seller User',
                'password' => Hash::make('password'),
                'role' => UserRole::Seller,
            ]
        );

        $purchasesUser = User::query()->updateOrCreate(
            ['email' => 'purchases@example.com'],
            [
                'name' => 'Purchases User',
                'password' => Hash::make('password'),
                'role' => UserRole::Purchases,
            ]
        );

        $catA = Category::query()->firstOrCreate(
            ['slug' => 'cigarettes'],
            ['name' => 'Cigarettes', 'description' => 'Tobacco products']
        );

        $catB = Category::query()->firstOrCreate(
            ['slug' => 'beverages'],
            ['name' => 'Beverages', 'description' => 'Drinks']
        );

        $listRetail = PriceList::query()->firstOrCreate(
            ['name' => 'Retail'],
            ['description' => 'Retail prices', 'is_default' => true, 'is_active' => true]
        );

        $listWholesale = PriceList::query()->firstOrCreate(
            ['name' => 'Wholesale'],
            ['description' => 'Wholesale prices', 'is_default' => false, 'is_active' => true]
        );

        $p1 = Product::query()->firstOrCreate(
            ['sku' => 'DEMO-001'],
            [
                'category_id' => $catA->id,
                'name' => 'Demo Product A',
                'slug' => Str::slug('demo-product-a'),
                'purchase_price' => 50,
                'sale_price' => 80,
                'stock' => 100,
                'min_stock' => 10,
                'unit' => 'box',
                'is_active' => true,
            ]
        );

        $p2 = Product::query()->firstOrCreate(
            ['sku' => 'DEMO-002'],
            [
                'category_id' => $catB->id,
                'name' => 'Demo Product B',
                'slug' => Str::slug('demo-product-b'),
                'purchase_price' => 20,
                'sale_price' => 35,
                'stock' => 200,
                'min_stock' => 20,
                'unit' => 'unit',
                'is_active' => true,
            ]
        );

        PriceListItem::query()->updateOrCreate(
            ['price_list_id' => $listRetail->id, 'product_id' => $p1->id],
            ['price' => 85]
        );

        PriceListItem::query()->updateOrCreate(
            ['price_list_id' => $listWholesale->id, 'product_id' => $p1->id],
            ['price' => 75]
        );

        Customer::query()->firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Demo Customer',
                'phone' => '1234567890',
                'type' => CustomerType::Retail,
                'price_list_id' => $listRetail->id,
                'balance' => 0,
                'is_active' => true,
            ]
        );

        Seller::query()->firstOrCreate(
            ['user_id' => $sellerUser->id],
            [
                'name' => 'Demo Seller',
                'commission_rate' => 5,
                'is_active' => true,
            ]
        );

        Supplier::query()->firstOrCreate(
            ['cuit' => '20-12345678-9'],
            [
                'name' => 'Demo Supplier',
                'phone' => '555-0000',
                'email' => 'supplier@example.com',
                'payment_terms_days' => 30,
                'balance' => 0,
                'is_active' => true,
            ]
        );
    }
}
