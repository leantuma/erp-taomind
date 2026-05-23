<x-erp-layout :title="__('Retenciones y Percepciones')">
    @include('partials.flash')
    <div class="mb-4 flex items-center justify-between">
        <div class="text-sm text-gray-500">
            <a href="{{ route('accounting.index') }}" class="hover:text-gray-700">{{ __('Contabilidad') }}</a>
            <span class="mx-1">/</span>{{ __('Retenciones y Percepciones') }}
        </div>
        <a href="{{ route('accounting.tax-withholdings.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white hover:bg-indigo-700">{{ __('Registrar') }}</a>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Recibidas (nos retienen)') }}</p>
            <p class="text-xl font-semibold text-red-700 mt-1">$ {{ number_format($totalReceived, 2, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">{{ __('Aplicadas (retenemos)') }}</p>
            <p class="text-xl font-semibold text-green-700 mt-1">$ {{ number_format($totalApplied, 2, ',', '.') }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-2">{{ __('Fecha') }}</th>
                    <th class="px-4 py-2">{{ __('Tipo') }}</th>
                    <th class="px-4 py-2">{{ __('Provincia') }}</th>
                    <th class="px-4 py-2">{{ __('N° Certificado') }}</th>
                    <th class="px-4 py-2">{{ __('Dirección') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('Importe') }}</th>
                    <th class="px-4 py-2 w-px"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($withholdings as $w)
                    <tr class="border-t border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-2 whitespace-nowrap">{{ $w->withholding_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">{{ $w->type->label() }}</td>
                        <td class="px-4 py-2">{{ $w->province ?? '—' }}</td>
                        <td class="px-4 py-2 font-mono text-xs">{{ $w->certificate_number ?? '—' }}</td>
                        <td class="px-4 py-2">
                            @if ($w->direction === 'received')
                                <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">{{ __('Recibida') }}</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ __('Aplicada') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right font-mono font-medium">$ {{ number_format($w->amount, 2, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right">
                            <form method="POST" action="{{ route('accounting.tax-withholdings.destroy', $w) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('{{ __('¿Eliminar?') }}')" class="text-xs text-red-500 hover:underline">{{ __('Eliminar') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-400">{{ __('No hay retenciones registradas.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $withholdings->links() }}</div>
</x-erp-layout>
