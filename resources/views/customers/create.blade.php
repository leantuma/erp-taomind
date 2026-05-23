<x-erp-layout :title="__('New customer')">
    @include('partials.flash')
    <form method="POST" action="{{ route('customers.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf
        <input name="name" class="w-full rounded border-gray-300" placeholder="{{ __('Name') }}" value="{{ old('name') }}" required />
        <input name="phone" class="w-full rounded border-gray-300" placeholder="{{ __('Phone') }}" value="{{ old('phone') }}" />
        <input name="email" type="email" class="w-full rounded border-gray-300" placeholder="{{ __('Email') }}" value="{{ old('email') }}" />
        <select name="type" class="w-full rounded border-gray-300"><option value="retail">retail</option><option value="wholesale">wholesale</option></select>
        <select name="price_list_id" class="w-full rounded border-gray-300"><option value="">{{ __('Price list') }}</option>@foreach($priceLists as $pl)<option value="{{ $pl->id }}">{{ $pl->name }}</option>@endforeach</select>
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
