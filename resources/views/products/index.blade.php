<x-erp-layout :title="__('Products')">
    @include('partials.flash')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-medium">{{ __('Products') }}</h2>
        <a href="{{ route('products.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New product') }}</a>
    </div>
    <div class="overflow-x-auto rounded-lg bg-white shadow">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50"><tr>
                <th class="px-4 py-2 text-left">{{ __('Name') }}</th>
                <th class="px-4 py-2">{{ __('SKU') }}</th>
                <th class="px-4 py-2">{{ __('Stock') }}</th>
                <th class="px-4 py-2">{{ __('Sale price') }}</th>
                <th class="px-4 py-2 w-px"></th>
            </tr></thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($products as $product)
                    <tr>
                        <td class="px-4 py-2">{{ $product->name }}</td>
                        <td class="px-4 py-2">{{ $product->sku }}</td>
                        <td class="px-4 py-2">{{ $product->stock }}</td>
                        <td class="px-4 py-2">{{ $product->sale_price }}</td>
                        <td class="px-4 py-2 text-right">
                            <x-table-row-actions
                                :show="route('products.show', $product)"
                                :edit="route('products.edit', $product)"
                                :delete="route('products.destroy', $product)"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</x-erp-layout>
