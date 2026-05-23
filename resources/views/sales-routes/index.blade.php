<x-erp-layout :title="__('Routes')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('sales-routes.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New route') }}</a></div>
    <div class="bg-white rounded shadow text-sm overflow-x-auto">
        <table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Name') }}</th><th>{{ __('Day') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
        <tbody>@foreach($routes as $r)<tr class="border-t"><td class="px-4 py-2">{{ $r->name }}</td><td>{{ $r->day_of_week }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('sales-routes.show', $r)" :edit="route('sales-routes.edit', $r)" :delete="route('sales-routes.destroy', $r)" /></td></tr>@endforeach</tbody></table>
    </div>
    <div class="mt-4">{{ $routes->links() }}</div>
</x-erp-layout>
