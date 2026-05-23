<x-erp-layout :title="__('Supplier payments')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('supplier-payments.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New payment') }}</a></div>
    <div class="bg-white rounded shadow text-sm"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Supplier') }}</th><th>{{ __('Amount') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
    <tbody>@foreach($payments as $p)<tr class="border-t"><td class="px-4 py-2">{{ $p->supplier->name }}</td><td>{{ $p->amount }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('supplier-payments.show', $p)" /></td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $payments->links() }}</div>
</x-erp-layout>
