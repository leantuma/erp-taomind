<x-erp-layout :title="__('Edit customer')">
    @include('partials.flash')
    <form method="POST" action="{{ route('customers.update', $customer) }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf @method('PUT')
        <input name="name" class="w-full rounded border-gray-300" value="{{ old('name', $customer->name) }}" required />
        <input name="phone" class="w-full rounded border-gray-300" value="{{ old('phone', $customer->phone) }}" />
        <select name="type" class="w-full rounded border-gray-300"><option value="retail" @selected($customer->type->value==='retail')>retail</option><option value="wholesale" @selected($customer->type->value==='wholesale')>wholesale</option></select>
        <select name="price_list_id" class="w-full rounded border-gray-300">@foreach($priceLists as $pl)<option value="{{ $pl->id }}" @selected($customer->price_list_id==$pl->id)>{{ $pl->name }}</option>@endforeach</select>
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
