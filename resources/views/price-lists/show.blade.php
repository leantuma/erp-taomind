<x-erp-layout :title="$priceList->name">
    @include('partials.flash')
    <div class="bg-white p-6 rounded shadow space-y-4">
        <form method="POST" action="{{ route('price-lists.items.sync', $priceList) }}" class="flex gap-2 items-end">
            @csrf
            <select name="product_id" class="rounded border-gray-300">@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select>
            <input type="number" step="0.01" name="price" class="rounded border-gray-300" placeholder="{{ __('Price') }}" required />
            <button class="rounded bg-indigo-600 px-3 py-2 text-white text-sm">{{ __('Add / update') }}</button>
        </form>
        <table class="min-w-full text-sm"><thead><tr><th class="text-left">{{ __('Product') }}</th><th>{{ __('Price') }}</th></tr></thead>
        <tbody>@foreach($priceList->items as $i)<tr class="border-t"><td>{{ $i->product->name }}</td><td>{{ $i->price }}</td></tr>@endforeach</tbody></table>
    </div>
</x-erp-layout>
