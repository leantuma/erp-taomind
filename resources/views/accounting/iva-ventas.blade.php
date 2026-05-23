<x-erp-layout :title="__('Libro IVA Ventas')">
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-sm text-gray-500">
            <a href="{{ route('accounting.index') }}" class="hover:text-gray-700">{{ __('Contabilidad') }}</a>
            <span class="mx-1">/</span>{{ __('Libro IVA Ventas') }}
        </div>
        <form method="GET" action="{{ route('accounting.iva-ventas') }}" class="flex items-center gap-2">
            <x-text-input type="date" name="from" :value="$from" class="text-sm" />
            <span class="text-gray-400">→</span>
            <x-text-input type="date" name="to" :value="$to" class="text-sm" />
            <x-primary-button class="py-1.5">{{ __('Filtrar') }}</x-primary-button>
        </form>
    </div>

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Neto Gravado') }}</p>
            <p class="text-xl font-semibold text-gray-900 mt-1">$ {{ number_format($totalNeto, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">{{ __('IVA Débito Fiscal') }}</p>
            <p class="text-xl font-semibold text-indigo-700 mt-1">$ {{ number_format($totalIva, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Total Facturas') }}</p>
            <p class="text-xl font-semibold text-gray-900 mt-1">$ {{ number_format($totalBruto, 2, ',', '.') }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-2">{{ __('Fecha') }}</th>
                    <th class="px-4 py-2">{{ __('Tipo') }}</th>
                    <th class="px-4 py-2">{{ __('N° Comprobante') }}</th>
                    <th class="px-4 py-2">{{ __('Cliente') }}</th>
                    <th class="px-4 py-2">{{ __('CUIT') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('Neto') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('IVA') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('Total') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-2 whitespace-nowrap">{{ $order->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">
                                {{ $order->invoice_type?->label() ?? '—' }}
                            </span>
                        </td>
                        <td class="px-4 py-2 font-mono text-xs">{{ $order->invoice_number ?? $order->order_number }}</td>
                        <td class="px-4 py-2">{{ $order->customer->name }}</td>
                        <td class="px-4 py-2 font-mono text-xs text-gray-500">{{ $order->customer->cuit ?? '—' }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($order->net_amount, 2, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($order->iva_amount, 2, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right font-mono font-medium">$ {{ number_format($order->total, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-400">
                            {{ __('No hay ventas con comprobante en el período seleccionado.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if ($orders->count())
                <tfoot class="bg-gray-50 font-semibold text-sm">
                    <tr class="border-t-2 border-gray-200">
                        <td colspan="5" class="px-4 py-2 text-right text-gray-500">{{ __('Totales') }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($totalNeto, 2, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($totalIva, 2, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($totalBruto, 2, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</x-erp-layout>
