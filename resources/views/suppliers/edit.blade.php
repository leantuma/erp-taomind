<x-erp-layout :title="__('Edit supplier')">
    @include('partials.flash')
    <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf @method('PUT')
        <input name="name" class="w-full rounded border-gray-300" value="{{ old('name', $supplier->name) }}" required />
        <input name="payment_terms_days" type="number" class="w-full rounded border-gray-300" value="{{ old('payment_terms_days', $supplier->payment_terms_days) }}" />
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
