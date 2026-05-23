<x-erp-layout :title="$seller->name">
    @include('partials.flash')
    <div class="bg-white p-6 rounded shadow"><a href="{{ route('sellers.edit', $seller) }}" class="text-indigo-600">{{ __('Edit') }}</a></div>
</x-erp-layout>
