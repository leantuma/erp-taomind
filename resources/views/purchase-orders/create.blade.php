<x-erp-layout :title="__('New purchase order')">
    @include('partials.flash')
    <form method="POST" action="{{ route('purchase-orders.store') }}" class="space-y-6 max-w-4xl">
        @csrf

        <div class="bg-white p-6 rounded-lg shadow space-y-4">
            <h3 class="font-medium text-gray-800">{{ __('Proveedor') }}</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="supplier_id" :value="__('Proveedor')" />
                    <select id="supplier_id" name="supplier_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        <option value="">— {{ __('Seleccionar') }} —</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->name }}{{ $s->cuit ? " — {$s->cuit}" : '' }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('supplier_id')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="expected_date" :value="__('Fecha esperada de entrega')" />
                    <x-text-input id="expected_date" name="expected_date" type="date" class="mt-1 block w-full" :value="old('expected_date')" />
                </div>
            </div>
            <div>
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_credit" value="1" {{ old('is_credit', '1') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600" />
                    {{ __('A crédito (cuenta corriente)') }}
                </label>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow space-y-4">
            <h3 class="font-medium text-gray-800">{{ __('Factura del proveedor') }} <span class="text-sm font-normal text-gray-500">({{ __('opcional, se puede registrar después') }})</span></h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="invoice_type" :value="__('Tipo de comprobante')" />
                    <select id="invoice_type" name="invoice_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">— {{ __('Sin comprobante aún') }} —</option>
                        @foreach ($invoiceTypes as $type)
                            <option value="{{ $type->value }}" {{ old('invoice_type') === $type->value ? 'selected' : '' }}>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('invoice_type')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="invoice_number" :value="__('N° de comprobante')" />
                    <x-text-input id="invoice_number" name="invoice_number" type="text" class="mt-1 block w-full"
                        :value="old('invoice_number')" placeholder="0001-00012345" />
                    <x-input-error :messages="$errors->get('invoice_number')" class="mt-1" />
                </div>
            </div>
            <p class="text-xs text-gray-400">{{ __('El IVA crédito fiscal se calcula automáticamente según la alícuota configurada en cada producto.') }}</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-medium text-gray-800 mb-3">{{ __('Items') }}</h3>
            @livewire('purchase-order-items')
        </div>

        <div>
            <x-input-label for="notes" :value="__('Observaciones')" />
            <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('purchase-orders.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Cancelar') }}</a>
            <x-primary-button>{{ __('Crear Orden de Compra') }}</x-primary-button>
        </div>
    </form>
</x-erp-layout>
