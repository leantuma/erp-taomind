<x-erp-layout :title="__('Record payment')">
    @include('partials.flash')
    <form method="POST" action="{{ route('customer-payments.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf
        <select name="customer_id" class="w-full rounded border-gray-300" required>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
        <input name="amount" type="number" step="0.01" class="w-full rounded border-gray-300" required />
        <input name="payment_method" class="w-full rounded border-gray-300" value="cash" />
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
