<x-erp-layout :title="__('Categories')">
    @include('partials.flash')
    <div class="flex justify-between mb-4"><a href="{{ route('categories.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white">{{ __('New') }}</a></div>
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="min-w-full text-sm"><thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">{{ __('Name') }}</th><th class="px-4 py-2 w-px"></th></tr></thead>
        <tbody>@foreach($categories as $c)<tr class="border-t"><td class="px-4 py-2">{{ $c->name }}</td><td class="px-4 py-2 text-right"><x-table-row-actions :show="route('categories.show', $c)" :edit="route('categories.edit', $c)" :delete="route('categories.destroy', $c)" /></td></tr>@endforeach</tbody></table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
</x-erp-layout>
