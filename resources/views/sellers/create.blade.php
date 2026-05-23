<x-erp-layout :title="__('New seller')">
    @include('partials.flash')
    <form method="POST" action="{{ route('sellers.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf
        <select name="user_id" class="w-full rounded border-gray-300"><option value="">{{ __('User (optional)') }}</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select>
        <input name="name" class="w-full rounded border-gray-300" required value="{{ old('name') }}" />
        <input name="phone" class="w-full rounded border-gray-300" value="{{ old('phone') }}" />
        <input name="commission_rate" type="number" step="0.01" class="w-full rounded border-gray-300" value="{{ old('commission_rate', 0) }}" />
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
