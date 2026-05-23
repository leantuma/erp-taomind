<x-erp-layout :title="__('New order')">
    @include('partials.flash')
    <form method="POST" action="{{ route('orders.store') }}" class="space-y-6 max-w-4xl">
        @csrf
        <div class="bg-white p-6 rounded shadow space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-600">{{ __('Customer') }}</label>
                    <select name="customer_id" class="mt-1 w-full rounded border-gray-300" required>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
                </div>
                <div>
                    <label class="text-sm text-gray-600">{{ __('Seller') }}</label>
                    <select name="seller_id" class="mt-1 w-full rounded border-gray-300"><option value="">{{ __('None') }}</option>@foreach($sellers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-600">{{ __('Payment method') }}</label>
                    <input name="payment_method" class="mt-1 w-full rounded border-gray-300" value="cash" required />
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input type="checkbox" name="is_credit" value="1" id="is_credit" />
                    <label for="is_credit">{{ __('Credit sale') }}</label>
                </div>
            </div>
            <div>
                <label class="text-sm text-gray-600">{{ __('Notes') }}</label>
                <textarea name="notes" class="mt-1 w-full rounded border-gray-300" rows="2"></textarea>
            </div>
        </div>
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-medium mb-2">{{ __('Items') }}</h3>
            @livewire('order-items-table')
        </div>
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-white">{{ __('Create order') }}</button>
    </form>
</x-erp-layout>
