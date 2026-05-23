<x-erp-layout :title="__('Flujo de Caja')">
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-sm text-gray-500">
            <a href="{{ route('accounting.index') }}" class="hover:text-gray-700">{{ __('Contabilidad') }}</a>
            <span class="mx-1">/</span>{{ __('Flujo de Caja') }}
        </div>
        <form method="GET" action="{{ route('accounting.cash-flow') }}" class="flex items-center gap-2">
            <x-text-input type="date" name="from" :value="$from" class="text-sm" />
            <span class="text-gray-400">→</span>
            <x-text-input type="date" name="to" :value="$to" class="text-sm" />
            <x-primary-button class="py-1.5">{{ __('Filtrar') }}</x-primary-button>
        </form>
    </div>

    <div class="max-w-xl bg-white rounded-lg border border-gray-200 shadow-sm p-6 space-y-3">
        <h2 class="text-base font-semibold text-gray-800 mb-2">{{ __('Flujo de Caja') }}</h2>

        <div class="flex justify-between py-1.5 text-sm border-b border-gray-100">
            <span class="text-gray-600">{{ __('(+) Entradas registradas') }}</span>
            <span class="font-mono text-green-700">$ {{ number_format($income, 2, ',', '.') }}</span>
        </div>
        <div class="flex justify-between py-1.5 text-sm border-b border-gray-100">
            <span class="text-gray-600">{{ __('(−) Salidas por compras') }}</span>
            <span class="font-mono text-red-600">$ {{ number_format($expense, 2, ',', '.') }}</span>
        </div>
        <div class="flex justify-between py-1.5 text-sm border-b border-gray-100">
            <span class="text-gray-600">{{ __('(−) Gastos operativos') }}</span>
            <span class="font-mono text-red-600">$ {{ number_format($operatingExpenses, 2, ',', '.') }}</span>
        </div>
        @php $net = $income - $expense - $operatingExpenses; @endphp
        <div class="flex justify-between py-2 text-sm font-semibold">
            <span>{{ __('= Flujo neto') }}</span>
            <span class="font-mono {{ $net >= 0 ? 'text-green-700' : 'text-red-700' }}">$ {{ number_format($net, 2, ',', '.') }}</span>
        </div>

        <p class="text-xs text-gray-400 pt-2">
            {{ __('Período') }}: {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}
        </p>
    </div>
</x-erp-layout>
