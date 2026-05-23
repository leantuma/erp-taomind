@php
    use App\Enums\OrderStatus;
@endphp
<x-erp-layout :title="__('Orders')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('orders.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New order') }}</a></div>
    <div class="bg-white rounded shadow text-sm overflow-x-auto">
        <table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Number') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
        <tbody>@foreach($orders as $o)<tr class="border-t"><td class="px-4 py-2">{{ $o->order_number }}</td><td>{{ $o->customer->name }}</td><td>{{ $o->total }}</td><td>{{ $o->status->value }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('orders.show', $o)" :delete="in_array($o->status, [OrderStatus::Pendiente, OrderStatus::Anulado], true) ? route('orders.destroy', $o) : null" /></td></tr>@endforeach</tbody></table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</x-erp-layout>
