<x-erp-layout :title="__('Today route')">
    @foreach($routes as $route)
        <div class="bg-white p-4 rounded shadow mb-4">
            <h3 class="font-medium">{{ $route->name }}</h3>
            <ul class="mt-2 space-y-2">
                @foreach($route->customers as $customer)
                    <li class="flex justify-between items-center border-b pb-2">
                        <span>{{ $customer->name }}</span>
                        <form method="POST" action="{{ route('seller.route-visit') }}" class="flex gap-2 items-center">
                            @csrf
                            <input type="hidden" name="route_customer_id" value="{{ $customer->pivot->id }}" />
                            <select name="status" class="text-sm rounded border-gray-300">
                                <option value="pending">{{ __('Pending') }}</option>
                                <option value="visited">{{ __('Visited') }}</option>
                                <option value="not_attended">{{ __('Not attended') }}</option>
                            </select>
                            <button class="text-xs rounded bg-indigo-600 px-2 py-1 text-white">{{ __('Save') }}</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</x-erp-layout>
