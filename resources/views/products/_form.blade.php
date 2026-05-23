@php
    $p = $product;
@endphp
<div>
    <label class="block text-sm font-medium text-gray-700">{{ __('Category') }}</label>
    <select name="category_id" class="mt-1 block w-full rounded-md border-gray-300" required>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('category_id', $p?->category_id) == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="block text-sm font-medium text-gray-700">{{ __('Name') }}</label>
    <input type="text" name="name" value="{{ old('name', $p?->name) }}" class="mt-1 block w-full rounded-md border-gray-300" required />
</div>
<div>
    <label class="block text-sm font-medium text-gray-700">{{ __('SKU') }}</label>
    <input type="text" name="sku" value="{{ old('sku', $p?->sku) }}" class="mt-1 block w-full rounded-md border-gray-300" required />
</div>
<div>
    <label class="block text-sm font-medium text-gray-700">{{ __('Description') }}</label>
    <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('description', $p?->description) }}</textarea>
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('Purchase price') }}</label>
        <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', $p?->purchase_price) }}" class="mt-1 block w-full rounded-md border-gray-300" required />
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('Sale price') }}</label>
        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $p?->sale_price) }}" class="mt-1 block w-full rounded-md border-gray-300" required />
    </div>
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('Stock') }}</label>
        <input type="number" step="0.0001" name="stock" value="{{ old('stock', $p?->stock) }}" class="mt-1 block w-full rounded-md border-gray-300" required />
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('Min stock') }}</label>
        <input type="number" step="0.0001" name="min_stock" value="{{ old('min_stock', $p?->min_stock) }}" class="mt-1 block w-full rounded-md border-gray-300" required />
    </div>
</div>
<div>
    <label class="block text-sm font-medium text-gray-700">{{ __('Unit') }}</label>
    <input type="text" name="unit" value="{{ old('unit', $p?->unit ?? 'unit') }}" class="mt-1 block w-full rounded-md border-gray-300" required />
</div>
<div class="flex items-center gap-2">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $p?->is_active ?? true)) />
    <span class="text-sm text-gray-700">{{ __('Active') }}</span>
</div>
