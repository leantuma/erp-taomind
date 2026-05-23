<x-erp-layout :title="__('Nueva Cuenta Contable')">
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('accounting.chart-accounts.index') }}" class="hover:text-gray-700">{{ __('Plan de Cuentas') }}</a>
        <span class="mx-1">/</span>{{ __('Nueva') }}
    </div>
    <div class="max-w-2xl bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('accounting.chart-accounts.store') }}" class="space-y-4">
            @csrf
            @include('accounting.chart-accounts._form')
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('accounting.chart-accounts.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Cancelar') }}</a>
                <x-primary-button>{{ __('Guardar') }}</x-primary-button>
            </div>
        </form>
    </div>
</x-erp-layout>
