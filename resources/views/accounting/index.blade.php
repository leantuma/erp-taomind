<x-erp-layout :title="__('Contabilidad')">
    <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
        <a href="{{ route('accounting.journal.index') }}" class="flex flex-col rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300 hover:shadow transition">
            <span class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Libro Diario') }}</span>
            <span class="mt-1 text-sm font-medium text-indigo-700">{{ __('Ver asientos') }} →</span>
        </a>
        <a href="{{ route('accounting.chart-accounts.index') }}" class="flex flex-col rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300 hover:shadow transition">
            <span class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Plan de Cuentas') }}</span>
            <span class="mt-1 text-sm font-medium text-indigo-700">{{ __('Ver cuentas') }} →</span>
        </a>
        <a href="{{ route('accounting.iva-ventas') }}" class="flex flex-col rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300 hover:shadow transition">
            <span class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Libro IVA Ventas') }}</span>
            <span class="mt-1 text-sm font-medium text-indigo-700">{{ __('Ver libro') }} →</span>
        </a>
        <a href="{{ route('accounting.iva-compras') }}" class="flex flex-col rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300 hover:shadow transition">
            <span class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Libro IVA Compras') }}</span>
            <span class="mt-1 text-sm font-medium text-indigo-700">{{ __('Ver libro') }} →</span>
        </a>
        <a href="{{ route('accounting.tax-withholdings.index') }}" class="flex flex-col rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300 hover:shadow transition">
            <span class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Retenciones / Percepciones') }}</span>
            <span class="mt-1 text-sm font-medium text-indigo-700">{{ __('Ver') }} →</span>
        </a>
        <a href="{{ route('accounting.profit-loss') }}" class="flex flex-col rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300 hover:shadow transition">
            <span class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Estado de Resultados') }}</span>
            <span class="mt-1 text-sm font-medium text-indigo-700">{{ __('Ver reporte') }} →</span>
        </a>
    </div>

    <h2 class="mb-3 text-sm font-semibold text-gray-600 uppercase tracking-wide">{{ __('Últimos movimientos contables') }}</h2>
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-2">{{ __('Tipo') }}</th>
                    <th class="px-4 py-2">{{ __('Categoría') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('Importe') }}</th>
                    <th class="px-4 py-2">{{ __('Descripción') }}</th>
                    <th class="px-4 py-2">{{ __('Fecha') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($entries as $e)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2">
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                {{ $e->type === 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }}">
                                {{ $e->type === 'income' ? __('Ingreso') : __('Egreso') }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-gray-500">{{ $e->category }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($e->amount, 2, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ $e->description }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $e->entry_date->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-400">{{ __('Sin movimientos.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-erp-layout>
