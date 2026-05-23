<x-erp-layout :title="$product->name">
    @include('partials.flash')
    <div class="bg-white p-6 rounded-lg shadow space-y-2">
        <p><span class="text-gray-500">{{ __('SKU') }}:</span> {{ $product->sku }}</p>
        <p><span class="text-gray-500">{{ __('Stock') }}:</span> {{ $product->stock }}</p>
        <p><span class="text-gray-500">{{ __('Sale price') }}:</span> {{ $product->sale_price }}</p>
        <a href="{{ route('products.edit', $product) }}" class="text-indigo-600">{{ __('Edit') }}</a>
    </div>
</x-erp-layout>
