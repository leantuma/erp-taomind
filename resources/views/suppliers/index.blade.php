<x-erp-layout :title="__('Suppliers')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('suppliers.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New') }}</a></div>
    <div class="bg-white rounded shadow text-sm overflow-x-auto"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Name') }}</th><th>{{ __('Balance') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
    <tbody>@foreach($suppliers as $s)<tr class="border-t"><td class="px-4 py-2">{{ $s->name }}</td><td>{{ $s->balance }}</td><td class="px-4 py-2 text-right w-px"><x-table-row-actions :show="route('suppliers.show', $s)" :edit="route('suppliers.edit', $s)" :delete="route('suppliers.destroy', $s)" /></td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $suppliers->links() }}</div>
</x-erp-layout>
