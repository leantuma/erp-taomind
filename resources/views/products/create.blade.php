<x-erp-layout :title="__('New product')">
    @include('partials.flash')
    <form method="POST" action="{{ route('products.store') }}" class="max-w-2xl space-y-4 bg-white p-6 rounded-lg shadow">
        @csrf
        @include('products._form', ['product' => null])
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
