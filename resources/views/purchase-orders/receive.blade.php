<x-erp-layout :title="__('Receive goods')">
    @include('partials.flash')
    <form method="POST" action="{{ route('goods-receipts.store', $purchaseOrder) }}" class="max-w-3xl bg-white p-6 rounded shadow space-y-4">
        @csrf
        @foreach($purchaseOrder->items as $i)
            <div class="flex gap-4 items-center border-b pb-2">
                <span class="flex-1">{{ $i->product->name }}</span>
                <span class="text-sm text-gray-500">{{ __('Remaining') }}: {{ bcsub((string)$i->quantity, (string)$i->received_quantity, 4) }}</span>
                <input type="hidden" name="lines[{{ $loop->index }}][purchase_order_item_id]" value="{{ $i->id }}" />
                <input type="number" step="0.0001" name="lines[{{ $loop->index }}][quantity_received]" class="w-32 rounded border-gray-300" placeholder="0" value="0" />
            </div>
        @endforeach
        <textarea name="notes" class="w-full rounded border-gray-300" placeholder="{{ __('Notes') }}"></textarea>
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Receive') }}</button>
    </form>
</x-erp-layout>
