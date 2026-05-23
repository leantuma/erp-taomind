<x-erp-layout :title="__('Edit product')">
    @include('partials.flash')
    <form method="POST" action="{{ route('products.update', $product) }}" class="max-w-2xl space-y-4 bg-white p-6 rounded-lg shadow">
        @csrf
        @method('PUT')
        @include('products._form', ['product' => $product])
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
