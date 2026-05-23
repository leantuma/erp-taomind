<x-erp-layout :title="$category->name">
    @include('partials.flash')
    <div class="bg-white p-6 rounded shadow"><p>{{ $category->description }}</p><a href="{{ route('categories.edit', $category) }}" class="text-indigo-600">{{ __('Edit') }}</a></div>
</x-erp-layout>
