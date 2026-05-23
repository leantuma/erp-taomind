<x-erp-layout :title="__('Edit price list')">
    @include('partials.flash')
    <form method="POST" action="{{ route('price-lists.update', $priceList) }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf @method('PUT')
        <input name="name" class="w-full rounded border-gray-300" value="{{ old('name', $priceList->name) }}" required />
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
