<x-erp-layout :title="__('Plan de Cuentas')">
    @include('partials.flash')
    <div class="mb-4 flex items-center justify-between">
        <div class="flex gap-2 text-sm">
            <a href="{{ route('accounting.index') }}" class="text-gray-500 hover:text-gray-700">{{ __('Contabilidad') }}</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-700">{{ __('Plan de Cuentas') }}</span>
        </div>
        <a href="{{ route('accounting.chart-accounts.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white hover:bg-indigo-700">{{ __('Nueva Cuenta') }}</a>
    </div>

    @foreach ($accounts as $typeLabel => $group)
        <div class="mb-6">
            <h2 class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">{{ $typeLabel }}</h2>
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-4 py-2">{{ __('Código') }}</th>
                            <th class="px-4 py-2">{{ __('Nombre') }}</th>
                            <th class="px-4 py-2">{{ __('Imputable') }}</th>
                            <th class="px-4 py-2">{{ __('Estado') }}</th>
                            <th class="px-4 py-2 w-px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($group as $account)
                            <tr class="border-t border-gray-100 {{ $account->parent_id ? 'bg-gray-50/50' : '' }}">
                                <td class="px-4 py-2 font-mono text-xs text-gray-600">{{ $account->code }}</td>
                                <td class="px-4 py-2 {{ $account->parent_id ? 'pl-8' : 'font-medium' }}">{{ $account->name }}</td>
                                <td class="px-4 py-2">
                                    @if ($account->allows_entries)
                                        <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ __('Sí') }}</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">{{ __('No') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2">
                                    @if ($account->is_active)
                                        <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ __('Activa') }}</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">{{ __('Inactiva') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-right">
                                    <x-table-row-actions
                                        :edit="route('accounting.chart-accounts.edit', $account)"
                                        :delete="route('accounting.chart-accounts.destroy', $account)"
                                    />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</x-erp-layout>
