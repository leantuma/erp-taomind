<x-erp-layout :title="__('Stock movements')">
    <div class="bg-white rounded shadow text-sm overflow-x-auto"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Product') }}</th><th>{{ __('Type') }}</th><th>{{ __('Qty') }}</th><th>{{ __('Date') }}</th></tr></thead>
    <tbody>@foreach($movements as $m)<tr class="border-t"><td class="px-4 py-2">{{ $m->product->name }}</td><td>{{ $m->type->value }}</td><td>{{ $m->quantity }}</td><td>{{ $m->created_at }}</td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $movements->links() }}</div>
</x-erp-layout>
