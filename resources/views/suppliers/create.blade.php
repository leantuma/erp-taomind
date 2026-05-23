<x-erp-layout :title="__('New supplier')">
    @include('partials.flash')
    <form method="POST" action="{{ route('suppliers.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf
        <input name="name" class="w-full rounded border-gray-300" required />
        <input name="payment_terms_days" type="number" class="w-full rounded border-gray-300" value="30" />
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
