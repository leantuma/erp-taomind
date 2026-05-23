<x-erp-layout :title="__('Sellers')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('sellers.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New') }}</a></div>
    <div class="bg-white rounded shadow overflow-x-auto text-sm">
        <table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">{{ __('Name') }}</th><th>{{ __('Commission %') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
        <tbody>@foreach($sellers as $s)<tr class="border-t"><td class="px-4 py-2">{{ $s->name }}</td><td>{{ $s->commission_rate }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('sellers.show', $s)" :edit="route('sellers.edit', $s)" :delete="route('sellers.destroy', $s)" /></td></tr>@endforeach</tbody></table>
    </div>
    <div class="mt-4">{{ $sellers->links() }}</div>
</x-erp-layout>
