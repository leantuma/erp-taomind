<x-erp-layout :title="__('Low stock')">
    <div class="bg-white rounded shadow text-sm"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Product') }}</th><th>{{ __('Stock') }}</th><th>{{ __('Min') }}</th></tr></thead>
    <tbody>@foreach($products as $p)<tr class="border-t"><td class="px-4 py-2">{{ $p->name }}</td><td>{{ $p->stock }}</td><td>{{ $p->min_stock }}</td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $products->links() }}</div>
</x-erp-layout>
