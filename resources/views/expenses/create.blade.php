<x-erp-layout :title="__('New expense')">
    <form method="POST" action="{{ route('expenses.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf
        <input name="category" class="w-full rounded border-gray-300" required />
        <input name="amount" type="number" step="0.01" class="w-full rounded border-gray-300" required />
        <input name="expense_date" type="date" class="w-full rounded border-gray-300" required value="{{ now()->toDateString() }}" />
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
