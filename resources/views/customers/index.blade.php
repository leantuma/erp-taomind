<x-erp-layout :title="__('Customers')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('customers.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New customer') }}</a></div>
    <div class="bg-white rounded shadow overflow-x-auto text-sm">
        <table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">{{ __('Name') }}</th><th>{{ __('Balance') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
        <tbody>@foreach($customers as $c)<tr class="border-t"><td class="px-4 py-2">{{ $c->name }}</td><td class="px-4 py-2">{{ $c->balance }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('customers.show', $c)" :edit="route('customers.edit', $c)" :delete="route('customers.destroy', $c)" /></td></tr>@endforeach</tbody></table>
    </div>
    <div class="mt-4">{{ $customers->links() }}</div>
</x-erp-layout>
