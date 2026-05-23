<x-erp-layout :title="__('Asiento') . ' ' . $journalEntry->entry_number">
    @include('partials.flash')
    <div class="mb-4 flex items-center justify-between">
        <div class="text-sm text-gray-500">
            <a href="{{ route('accounting.journal.index') }}" class="hover:text-gray-700">{{ __('Libro Diario') }}</a>
            <span class="mx-1">/</span>{{ $journalEntry->entry_number }}
        </div>
        @if ($journalEntry->status->value === 'asentado')
            <form method="POST" action="{{ route('accounting.journal.cancel', $journalEntry) }}">
                @csrf
                @method('PATCH')
                <button type="submit" onclick="return confirm('{{ __('¿Anular este asiento?') }}')"
                    class="rounded-md border border-red-300 px-3 py-1.5 text-sm text-red-600 hover:bg-red-50">
                    {{ __('Anular') }}
                </button>
            </form>
        @endif
    </div>

    <div class="max-w-4xl space-y-4">
        <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-5 grid grid-cols-3 gap-4 text-sm">
            <div>
                <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('N° Asiento') }}</span>
                <span class="font-mono font-medium">{{ $journalEntry->entry_number }}</span>
            </div>
            <div>
                <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Fecha') }}</span>
                <span>{{ $journalEntry->entry_date->format('d/m/Y') }}</span>
            </div>
            <div>
                <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Estado') }}</span>
                @php $color = $journalEntry->status->color() @endphp
                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                    @if ($color === 'green') bg-green-100 text-green-800
                    @elseif ($color === 'yellow') bg-yellow-100 text-yellow-800
                    @else bg-red-100 text-red-700 @endif">
                    {{ $journalEntry->status->label() }}
                </span>
            </div>
            <div class="col-span-3">
                <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Descripción') }}</span>
                <span>{{ $journalEntry->description }}</span>
            </div>
            @if ($journalEntry->notes)
                <div class="col-span-3">
                    <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Observaciones') }}</span>
                    <span class="text-gray-600">{{ $journalEntry->notes }}</span>
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-2">{{ __('Cuenta') }}</th>
                        <th class="px-4 py-2">{{ __('Descripción') }}</th>
                        <th class="px-4 py-2 text-right">{{ __('Debe') }}</th>
                        <th class="px-4 py-2 text-right">{{ __('Haber') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($journalEntry->lines as $line)
                        <tr class="border-t border-gray-100">
                            <td class="px-4 py-2">
                                <span class="font-mono text-xs text-gray-500">{{ $line->account->code }}</span>
                                <span class="ml-2">{{ $line->account->name }}</span>
                            </td>
                            <td class="px-4 py-2 text-gray-500">{{ $line->description }}</td>
                            <td class="px-4 py-2 text-right font-mono">
                                @if ($line->debit > 0)$ {{ number_format($line->debit, 2, ',', '.') }}@endif
                            </td>
                            <td class="px-4 py-2 text-right font-mono">
                                @if ($line->credit > 0)$ {{ number_format($line->credit, 2, ',', '.') }}@endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 font-semibold">
                    <tr class="border-t border-gray-200">
                        <td colspan="2" class="px-4 py-2 text-right text-sm">{{ __('Totales') }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($journalEntry->lines->sum('debit'), 2, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right font-mono">$ {{ number_format($journalEntry->lines->sum('credit'), 2, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</x-erp-layout>
