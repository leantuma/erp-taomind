<x-erp-layout :title="__('Registrar Retención / Percepción')">
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('accounting.tax-withholdings.index') }}" class="hover:text-gray-700">{{ __('Retenciones y Percepciones') }}</a>
        <span class="mx-1">/</span>{{ __('Nueva') }}
    </div>

    <div class="max-w-2xl bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('accounting.tax-withholdings.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="type" :value="__('Tipo')" />
                    <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        @foreach ($types as $type)
                            <option value="{{ $type->value }}" {{ old('type') === $type->value ? 'selected' : '' }}>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('type')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="direction" :value="__('Dirección')" />
                    <select id="direction" name="direction" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <option value="received" {{ old('direction', 'received') === 'received' ? 'selected' : '' }}>{{ __('Recibida (el cliente nos retiene)') }}</option>
                        <option value="applied" {{ old('direction') === 'applied' ? 'selected' : '' }}>{{ __('Aplicada (nosotros retenemos al proveedor)') }}</option>
                    </select>
                    <x-input-error :messages="$errors->get('direction')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="withholding_date" :value="__('Fecha')" />
                    <x-text-input id="withholding_date" name="withholding_date" type="date" class="mt-1 block w-full"
                        :value="old('withholding_date', now()->toDateString())" required />
                    <x-input-error :messages="$errors->get('withholding_date')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="province" :value="__('Provincia')" />
                    <x-text-input id="province" name="province" type="text" class="mt-1 block w-full"
                        :value="old('province')" placeholder="{{ __('Ej. Buenos Aires') }}" />
                    <x-input-error :messages="$errors->get('province')" class="mt-1" />
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <x-input-label for="amount" :value="__('Importe')" />
                    <x-text-input id="amount" name="amount" type="number" step="0.01" min="0.01"
                        class="mt-1 block w-full" :value="old('amount')" required />
                    <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="base_amount" :value="__('Base imponible')" />
                    <x-text-input id="base_amount" name="base_amount" type="number" step="0.01" min="0"
                        class="mt-1 block w-full" :value="old('base_amount')" />
                    <x-input-error :messages="$errors->get('base_amount')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="rate" :value="__('Alícuota (%)')" />
                    <x-text-input id="rate" name="rate" type="number" step="0.0001" min="0" max="100"
                        class="mt-1 block w-full" :value="old('rate')" placeholder="3.5" />
                    <x-input-error :messages="$errors->get('rate')" class="mt-1" />
                </div>
            </div>

            <div>
                <x-input-label for="certificate_number" :value="__('N° de Certificado')" />
                <x-text-input id="certificate_number" name="certificate_number" type="text" class="mt-1 block w-full"
                    :value="old('certificate_number')" />
                <x-input-error :messages="$errors->get('certificate_number')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="notes" :value="__('Observaciones')" />
                <textarea id="notes" name="notes" rows="2"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('accounting.tax-withholdings.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Cancelar') }}</a>
                <x-primary-button>{{ __('Guardar') }}</x-primary-button>
            </div>
        </form>
    </div>
</x-erp-layout>
