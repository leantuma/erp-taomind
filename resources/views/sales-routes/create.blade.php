<x-erp-layout :title="__('New route')">
    @include('partials.flash')
    <form method="POST" action="{{ route('sales-routes.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-3">
        @csrf
        <select name="seller_id" class="w-full rounded border-gray-300" required>@foreach($sellers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select>
        <input name="name" class="w-full rounded border-gray-300" required />
        <input name="day_of_week" type="number" min="0" max="6" class="w-full rounded border-gray-300" required value="1" />
        <textarea name="description" class="w-full rounded border-gray-300"></textarea>
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
