<x-erp-layout :title="__('Libro Diario')">
    @include('partials.flash')
    <div class="mb-4 flex items-center justify-between">
        <div class="flex gap-2 text-sm">
            <a href="{{ route('accounting.index') }}" class="text-gray-500 hover:text-gray-700">{{ __('Contabilidad') }}</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-700">{{ __('Libro Diario') }}</span>
        </div>
        <a href="{{ route('accounting.journal.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white hover:bg-indigo-700">{{ __('Nuevo Asiento') }}</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-2">{{ __('N° Asiento') }}</th>
                    <th class="px-4 py-2">{{ __('Fecha') }}</th>
                    <th class="px-4 py-2">{{ __('Descripción') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('Debe') }}</th>
                    <th class="px-4 py-2 text-right">{{ __('Haber') }}</th>
                    <th class="px-4 py-2">{{ __('Estado') }}</th>
                    <th class="px-4 py-2 w-px"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($entries as $entry)
                    <tr class="border-t border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono text-xs text-gray-600">{{ $entry->entry_number }}</td>
                        <td class="px-4 py-2 whitespace-nowrap">{{ $entry->entry_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">{{ $entry->description }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($entry->lines->sum('debit'), 2, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($entry->lines->sum('credit'), 2, ',', '.') }}</td>
                        <td class="px-4 py-2">
                            @php $color = $entry->status->color() @endphp
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                @if ($color === 'green') bg-green-100 text-green-800
                                @elseif ($color === 'yellow') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-700 @endif">
                                {{ $entry->status->label() }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('accounting.journal.show', $entry) }}" class="text-xs text-indigo-600 hover:underline">{{ __('Ver') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-400">{{ __('No hay asientos registrados.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $entries->links() }}</div>
</x-erp-layout>
