<x-erp-layout :title="$customer->name">
    @include('partials.flash')
    <div class="bg-white p-6 rounded shadow space-y-2">
        <p>{{ __('Balance') }}: {{ $customer->balance }}</p>
        <a href="{{ route('customers.edit', $customer) }}" class="text-indigo-600">{{ __('Edit') }}</a>
    </div>
</x-erp-layout>
