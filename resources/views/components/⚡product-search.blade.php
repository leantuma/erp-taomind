<?php

use App\Models\Product;
use Livewire\Component;

new class extends Component
{
    public string $search = '';

    /** @var array<int, array{id: int, name: string, sku: string, sale_price: string}> */
    public array $results = [];

    public function updatedSearch(string $value): void
    {
        if ($value === '') {
            $this->results = [];

            return;
        }

        $this->results = Product::query()
            ->active()
            ->where(function ($q) use ($value): void {
                $q->where('name', 'like', '%'.$value.'%')
                    ->orWhere('sku', 'like', '%'.$value.'%');
            })
            ->orderBy('name')
            ->limit(15)
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'sku' => $p->sku,
                'sale_price' => (string) $p->sale_price,
            ])
            ->all();
    }
};
?>

<div>
    <label class="block text-sm font-medium text-gray-700">{{ __('Search products') }}</label>
    <input type="text" wire:model.live="search" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="{{ __('Name or SKU') }}" />
    <ul class="mt-2 divide-y divide-gray-200 rounded border border-gray-200 bg-white text-sm max-h-48 overflow-y-auto">
        @foreach($results as $product)
            <li class="px-3 py-2 flex justify-between gap-2">
                <span>{{ $product['name'] }} <span class="text-gray-500">({{ $product['sku'] }})</span></span>
                <span class="text-gray-600">{{ $product['sale_price'] }}</span>
            </li>
        @endforeach
    </ul>
</div>
