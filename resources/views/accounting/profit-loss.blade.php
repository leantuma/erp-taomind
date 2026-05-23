<x-erp-layout :title="__('Estado de Resultados')">
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-sm text-gray-500">
            <a href="{{ route('accounting.index') }}" class="hover:text-gray-700">{{ __('Contabilidad') }}</a>
            <span class="mx-1">/</span>{{ __('Estado de Resultados') }}
        </div>
        <form method="GET" action="{{ route('accounting.profit-loss') }}" class="flex items-center gap-2">
            <x-text-input type="date" name="from" :value="$from" class="text-sm" />
            <span class="text-gray-400">→</span>
            <x-text-input type="date" name="to" :value="$to" class="text-sm" />
            <x-primary-button class="py-1.5">{{ __('Filtrar') }}</x-primary-button>
        </form>
    </div>

    <div class="max-w-xl bg-white rounded-lg border border-gray-200 shadow-sm p-6 space-y-0">
        <h2 class="text-base font-semibold text-gray-800 mb-4">{{ __('Estado de Resultados') }}</h2>

        <div class="border-b border-gray-100 pb-4 mb-4">
            <div class="flex justify-between py-1.5 text-sm">
                <span class="text-gray-600">{{ __('(+) Ventas netas') }}</span>
                <span class="font-mono">$ {{ number_format($sales, 2, ',', '.') }}</span>
            </div>
            <div class="flex justify-between py-1.5 text-sm">
                <span class="text-gray-600">{{ __('(−) Costo de mercaderías vendidas') }}</span>
                <span class="font-mono text-red-600">$ {{ number_format($cogs, 2, ',', '.') }}</span>
            </div>
            <div class="flex justify-between py-2 text-sm font-semibold border-t border-dashed border-gray-200 mt-1">
                <span>{{ __('= Resultado Bruto') }}</span>
                <span class="font-mono {{ $gross >= 0 ? 'text-green-700' : 'text-red-700' }}">$ {{ number_format($gross, 2, ',', '.') }}</span>
            </div>
        </div>

        <div class="border-b border-gray-100 pb-4 mb-4">
            <div class="flex justify-between py-1.5 text-sm">
                <span class="text-gray-600">{{ __('(−) Gastos operativos') }}</span>
                <span class="font-mono text-red-600">$ {{ number_format($expenses, 2, ',', '.') }}</span>
            </div>
        </div>

        <div class="flex justify-between py-2 text-base font-bold">
            <span>{{ __('= Resultado Neto') }}</span>
            <span class="font-mono {{ $net >= 0 ? 'text-green-700' : 'text-red-700' }}">$ {{ number_format($net, 2, ',', '.') }}</span>
        </div>

        <p class="text-xs text-gray-400 mt-4">
            {{ __('Período') }}: {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}
        </p>
    </div>
</x-erp-layout>
