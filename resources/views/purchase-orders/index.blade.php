@php
    use App\Enums\PurchaseOrderStatus;
@endphp
<x-erp-layout :title="__('Purchase orders')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('purchase-orders.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New') }}</a></div>
    <div class="bg-white rounded shadow text-sm overflow-x-auto"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Number') }}</th><th>{{ __('Supplier') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
    <tbody>@foreach($purchaseOrders as $po)<tr class="border-t"><td class="px-4 py-2">{{ $po->order_number }}</td><td>{{ $po->supplier->name }}</td><td>{{ $po->total }}</td><td>{{ $po->status->value }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('purchase-orders.show', $po)" :delete="! in_array($po->status, [PurchaseOrderStatus::Received, PurchaseOrderStatus::Cancelled], true) ? route('purchase-orders.destroy', $po) : null" :delete-confirm-message="__('Cancel this purchase order?')" :delete-label="__('Cancel')" /></td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $purchaseOrders->links() }}</div>
</x-erp-layout>
