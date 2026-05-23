<x-erp-layout :title="$salesRoute->name">
    @include('partials.flash')
    <div class="bg-white p-6 rounded shadow space-y-4">
        <form method="POST" action="{{ route('sales-routes.customers', $salesRoute) }}">
            @csrf
            <p class="font-medium">{{ __('Assign customers') }}</p>
            <select name="customer_ids[]" multiple class="w-full h-40 rounded border-gray-300">
                @foreach(\App\Models\Customer::orderBy('name')->get() as $c)
                    <option value="{{ $c->id }}" @selected($salesRoute->customers->contains($c->id))>{{ $c->name }}</option>
                @endforeach
            </select>
            <button class="mt-2 rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
        </form>
    </div>
</x-erp-layout>
