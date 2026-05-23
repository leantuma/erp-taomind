<x-erp-layout :title="__('Supplier payment')">
    @include('partials.flash')
    <form method="POST" action="{{ route('supplier-payments.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf
        <select name="supplier_id" class="w-full rounded border-gray-300" required>@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
        <input name="amount" type="number" step="0.01" class="w-full rounded border-gray-300" required />
        <input name="payment_method" class="w-full rounded border-gray-300" value="transfer" />
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
