<x-erp-layout :title="__('New category')">
    @include('partials.flash')
    <form method="POST" action="{{ route('categories.store') }}" class="max-w-xl bg-white p-6 rounded shadow space-y-4">
        @csrf
        <div><label class="block text-sm">{{ __('Name') }}</label><input name="name" class="mt-1 w-full rounded border-gray-300" required value="{{ old('name') }}" /></div>
        <div><label class="block text-sm">{{ __('Description') }}</label><textarea name="description" class="mt-1 w-full rounded border-gray-300">{{ old('description') }}</textarea></div>
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
