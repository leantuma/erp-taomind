<x-erp-layout :title="__('Edit category')">
    @include('partials.flash')
    <form method="POST" action="{{ route('categories.update', $category) }}" class="max-w-xl bg-white p-6 rounded shadow space-y-4">
        @csrf @method('PUT')
        <div><label class="block text-sm">{{ __('Name') }}</label><input name="name" class="mt-1 w-full rounded border-gray-300" required value="{{ old('name', $category->name) }}" /></div>
        <div><label class="block text-sm">{{ __('Description') }}</label><textarea name="description" class="mt-1 w-full rounded border-gray-300">{{ old('description', $category->description) }}</textarea></div>
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ __('Save') }}</button>
    </form>
</x-erp-layout>
