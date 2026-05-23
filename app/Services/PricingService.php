<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Product;

class PricingService
{
    public function getPriceForCustomer(Product $product, Customer $customer): string
    {
        if ($customer->price_list_id) {
            $customer->loadMissing('priceList.items');
            $item = $customer->priceList?->items->firstWhere('product_id', $product->id);
            if ($item) {
                return (string) $item->price;
            }
        }

        return $this->getDefaultPrice($product);
    }

    public function getDefaultPrice(Product $product): string
    {
        return (string) $product->sale_price;
    }

    public function applyPriceList(Customer $customer, \App\Models\PriceList $priceList): void
    {
        $customer->update(['price_list_id' => $priceList->id]);
    }
}
