<x-erp-layout :title="__('Expenses')">
    @include('partials.flash')
    <div class="mb-4"><a href="{{ route('expenses.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New') }}</a></div>
    <div class="bg-white rounded shadow text-sm"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2">{{ __('Category') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Date') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
    <tbody>@foreach($expenses as $e)<tr class="border-t"><td class="px-4 py-2">{{ $e->category }}</td><td>{{ $e->amount }}</td><td>{{ $e->expense_date }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('expenses.show', $e)" :edit="route('expenses.edit', $e)" :delete="route('expenses.destroy', $e)" /></td></tr>@endforeach</tbody></table></div>
    <div class="mt-4">{{ $expenses->links() }}</div>
</x-erp-layout>
