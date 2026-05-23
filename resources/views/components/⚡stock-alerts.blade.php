<?php

use App\Models\Product;
use Livewire\Component;

new class extends Component
{
    /** @var \Illuminate\Database\Eloquent\Collection<int, Product> */
    public $products;

    public function mount(): void
    {
        $this->products = Product::query()->active()->lowStock()->orderBy('name')->limit(10)->get();
    }
};
?>

<div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
    <h3 class="text-sm font-semibold text-amber-900">{{ __('Low stock') }}</h3>
    <ul class="mt-2 text-sm text-amber-900 space-y-1">
        @forelse($products as $product)
            <li>{{ $product->name }} — {{ __('Stock') }}: {{ $product->stock }} / {{ __('Min') }}: {{ $product->min_stock }}</li>
        @empty
            <li>{{ __('No low stock products.') }}</li>
        @endforelse
    </ul>
</div>
