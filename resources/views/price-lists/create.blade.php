<x-erp-layout :title="__('New price list')">
    @include('partials.flash')
    <form method="POST" action="{{ route('price-lists.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf
        <input name="name" class="w-full rounded border-gray-300" required />
        <textarea name="description" class="w-full rounded border-gray-300"></textarea>
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
