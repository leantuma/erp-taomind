<x-erp-layout :title="__('Seller dashboard')">
    <div class="bg-white p-6 rounded shadow">
        <p>{{ __('Welcome') }}{{ $seller ? ', '.$seller->name : '' }}</p>
        <a href="{{ route('seller.today-route') }}" class="text-indigo-600">{{ __('Today route') }}</a>
    </div>
</x-erp-layout>
