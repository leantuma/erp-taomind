<x-erp-layout :title="__('Edit expense')">
    <form method="POST" action="{{ route('expenses.update', $expense) }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf @method('PUT')
        <input name="category" class="w-full rounded border-gray-300" value="{{ old('category', $expense->category) }}" required />
        <input name="amount" type="number" step="0.01" class="w-full rounded border-gray-300" value="{{ old('amount', $expense->amount) }}" required />
        <input name="expense_date" type="date" class="w-full rounded border-gray-300" value="{{ old('expense_date', $expense->expense_date->toDateString()) }}" required />
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
