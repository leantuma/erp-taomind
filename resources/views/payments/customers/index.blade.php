<x-erp-layout :title="__('Customer payments')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('customer-payments.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New payment') }}</a></div>
    <div class="bg-white rounded shadow text-sm"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Customer') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Date') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
    <tbody>@foreach($payments as $p)<tr class="border-t"><td class="px-4 py-2">{{ $p->customer->name }}</td><td>{{ $p->amount }}</td><td>{{ $p->created_at }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('customer-payments.show', $p)" /></td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $payments->links() }}</div>
</x-erp-layout>
