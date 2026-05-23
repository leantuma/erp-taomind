<x-erp-layout :title="$supplier->name">
    @include('partials.flash')
    <div class="bg-white p-6 rounded shadow"><p>{{ __('Balance') }}: {{ $supplier->balance }}</p></div>
</x-erp-layout>
