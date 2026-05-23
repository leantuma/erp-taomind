<x-erp-layout :title="__('Balance')">
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('accounting.index') }}" class="hover:text-gray-700">{{ __('Contabilidad') }}</a>
        <span class="mx-1">/</span>{{ __('Balance') }}
    </div>

    <div class="max-w-2xl space-y-4">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-800 mb-4">{{ __('Balance General (simplificado)') }}</h2>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-3">{{ __('ACTIVO') }}</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ __('Cuentas a Cobrar Clientes') }}</span>
                            <span class="font-mono">$ {{ number_format($ar, 2, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ __('Retenciones a Recuperar') }}</span>
                            <span class="font-mono">$ {{ number_format($totalWithholdingsReceived, 2, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-dashed border-gray-200 pt-2 flex justify-between text-sm font-semibold">
                            <span>{{ __('Total Activo') }}</span>
                            <span class="font-mono">$ {{ number_format($ar + $totalWithholdingsReceived, 2, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500 mb-3">{{ __('PASIVO') }}</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ __('Proveedores a Pagar') }}</span>
                            <span class="font-mono">$ {{ number_format($ap, 2, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-dashed border-gray-200 pt-2 flex justify-between text-sm font-semibold">
                            <span>{{ __('Total Pasivo') }}</span>
                            <span class="font-mono">$ {{ number_format($ap, 2, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @php $equity = ($ar + $totalWithholdingsReceived) - $ap; @endphp
            <div class="mt-5 pt-4 border-t border-gray-200">
                <div class="flex justify-between text-sm font-bold">
                    <span>{{ __('Patrimonio Neto (estimado)') }}</span>
                    <span class="font-mono {{ $equity >= 0 ? 'text-green-700' : 'text-red-700' }}">$ {{ number_format($equity, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <p class="text-xs text-gray-400 px-1">
            {{ __('Los valores de cuentas a cobrar/pagar se basan en los saldos actuales de clientes y proveedores.') }}
        </p>
    </div>
</x-erp-layout>
