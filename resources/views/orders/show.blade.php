<x-erp-layout :title="$order->order_number">
    @include('partials.flash')
    <div class="bg-white p-6 rounded shadow space-y-4">
        <p>{{ __('Status') }}: {{ $order->status->value }} | {{ __('Total') }}: {{ $order->total }}</p>
        <table class="min-w-full text-sm border"><thead><tr><th class="text-left p-2">{{ __('Product') }}</th><th>{{ __('Qty') }}</th><th>{{ __('Price') }}</th><th>{{ __('Subtotal') }}</th></tr></thead>
        <tbody>@foreach($order->items as $i)<tr class="border-t"><td class="p-2">{{ $i->product->name }}</td><td>{{ $i->quantity }}</td><td>{{ $i->unit_price }}</td><td>{{ $i->subtotal }}</td></tr>@endforeach</tbody></table>
        @if($order->status->value === 'pending')
            <form method="POST" action="{{ route('orders.confirm', $order) }}" class="inline">@csrf<button class="rounded bg-green-600 px-3 py-1 text-white text-sm">{{ __('Confirm') }}</button></form>
        @endif
        <form method="POST" action="{{ route('orders.cancel', $order) }}" class="inline" onsubmit="return confirm(@js(__('Cancel this order?')))">@csrf<button class="rounded bg-red-600 px-3 py-1 text-white text-sm">{{ __('Cancel') }}</button></form>
    </div>
</x-erp-layout>
