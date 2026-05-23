<x-erp-layout :title="__('Price lists')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('price-lists.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New') }}</a></div>
    <div class="bg-white rounded shadow text-sm"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Name') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
    <tbody>@foreach($priceLists as $pl)<tr class="border-t"><td class="px-4 py-2">{{ $pl->name }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('price-lists.show', $pl)" :edit="route('price-lists.edit', $pl)" :delete="route('price-lists.destroy', $pl)" /></td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $priceLists->links() }}</div>
</x-erp-layout>
