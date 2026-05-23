<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="code" :value="__('Código')" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code', $chartAccount->code ?? '')" required placeholder="1.1.01" />
        <x-input-error :messages="$errors->get('code')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="type" :value="__('Tipo')" />
        <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            @foreach ($types as $type)
                <option value="{{ $type->value }}" {{ old('type', $chartAccount->type->value ?? '') === $type->value ? 'selected' : '' }}>
                    {{ $type->label() }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-1" />
    </div>
</div>

<div>
    <x-input-label for="name" :value="__('Nombre')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $chartAccount->name ?? '')" required />
    <x-input-error :messages="$errors->get('name')" class="mt-1" />
</div>

<div>
    <x-input-label for="parent_id" :value="__('Cuenta Padre')" />
    <select id="parent_id" name="parent_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
        <option value="">— {{ __('Sin cuenta padre') }} —</option>
        @foreach ($parents as $parent)
            <option value="{{ $parent->id }}" {{ old('parent_id', $chartAccount->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                {{ $parent->code }} – {{ $parent->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('parent_id')" class="mt-1" />
</div>

<div>
    <x-input-label for="description" :value="__('Descripción')" />
    <x-text-input id="description" name="description" type="text" class="mt-1 block w-full" :value="old('description', $chartAccount->description ?? '')" />
    <x-input-error :messages="$errors->get('description')" class="mt-1" />
</div>

<div class="flex gap-6">
    <label class="flex items-center gap-2 text-sm text-gray-700">
        <input type="checkbox" name="allows_entries" value="1" {{ old('allows_entries', $chartAccount->allows_entries ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600" />
        {{ __('Permite asientos (cuenta imputable)') }}
    </label>
    <label class="flex items-center gap-2 text-sm text-gray-700">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $chartAccount->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600" />
        {{ __('Activa') }}
    </label>
</div>
