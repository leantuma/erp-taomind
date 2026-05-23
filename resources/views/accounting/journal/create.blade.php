<x-erp-layout :title="__('Nuevo Asiento Contable')">
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('accounting.journal.index') }}" class="hover:text-gray-700">{{ __('Libro Diario') }}</a>
        <span class="mx-1">/</span>{{ __('Nuevo') }}
    </div>

    <div class="max-w-4xl bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('accounting.journal.store') }}" x-data="journalForm()">
            @csrf

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <x-input-label for="entry_date" :value="__('Fecha')" />
                    <x-text-input id="entry_date" name="entry_date" type="date" class="mt-1 block w-full"
                        :value="old('entry_date', now()->toDateString())" required />
                    <x-input-error :messages="$errors->get('entry_date')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="description" :value="__('Descripción del asiento')" />
                    <x-text-input id="description" name="description" type="text" class="mt-1 block w-full"
                        :value="old('description')" required />
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>
            </div>

            @if ($errors->has('lines'))
                <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700">{{ $errors->first('lines') }}</div>
            @endif

            <div class="mb-4 overflow-hidden rounded-lg border border-gray-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-medium uppercase text-gray-500">
                        <tr>
                            <th class="px-3 py-2 w-1/2">{{ __('Cuenta') }}</th>
                            <th class="px-3 py-2">{{ __('Descripción línea') }}</th>
                            <th class="px-3 py-2 text-right">{{ __('Debe') }}</th>
                            <th class="px-3 py-2 text-right">{{ __('Haber') }}</th>
                            <th class="px-3 py-2 w-px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(line, index) in lines" :key="index">
                            <tr class="border-t border-gray-100">
                                <td class="px-3 py-1.5">
                                    <select :name="`lines[${index}][chart_account_id]`" class="w-full rounded border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">— {{ __('Seleccionar') }} —</option>
                                        @foreach ($accounts as $account)
                                            <option value="{{ $account->id }}">{{ $account->code }} – {{ $account->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-3 py-1.5">
                                    <input :name="`lines[${index}][description]`" type="text" class="w-full rounded border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                </td>
                                <td class="px-3 py-1.5">
                                    <input :name="`lines[${index}][debit]`" type="number" step="0.01" min="0"
                                        x-model="line.debit" @input="recalc()"
                                        class="w-28 rounded border-gray-300 text-right text-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                </td>
                                <td class="px-3 py-1.5">
                                    <input :name="`lines[${index}][credit]`" type="number" step="0.01" min="0"
                                        x-model="line.credit" @input="recalc()"
                                        class="w-28 rounded border-gray-300 text-right text-sm focus:border-indigo-500 focus:ring-indigo-500" />
                                </td>
                                <td class="px-3 py-1.5">
                                    <button type="button" @click="removeLine(index)" class="text-red-500 hover:text-red-700 text-xs">✕</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot class="bg-gray-50 text-sm font-medium">
                        <tr class="border-t border-gray-200">
                            <td colspan="2" class="px-3 py-2 text-right text-gray-500">{{ __('Totales') }}</td>
                            <td class="px-3 py-2 text-right font-mono" x-text="'$ ' + totalDebit.toFixed(2)"></td>
                            <td class="px-3 py-2 text-right font-mono" x-text="'$ ' + totalCredit.toFixed(2)"></td>
                            <td class="px-3 py-2">
                                <span x-show="!balanced" class="text-xs text-red-600 font-semibold">{{ __('¡No balancea!') }}</span>
                                <span x-show="balanced" class="text-xs text-green-600 font-semibold">✓</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <button type="button" @click="addLine()" class="mb-6 text-sm text-indigo-600 hover:underline">
                + {{ __('Agregar línea') }}
            </button>

            <div class="mb-6">
                <x-input-label for="notes" :value="__('Observaciones')" />
                <textarea id="notes" name="notes" rows="2"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('accounting.journal.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Cancelar') }}</a>
                <x-primary-button>{{ __('Asentar') }}</x-primary-button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function journalForm() {
            return {
                lines: [
                    { debit: 0, credit: 0 },
                    { debit: 0, credit: 0 },
                ],
                totalDebit: 0,
                totalCredit: 0,
                balanced: false,
                addLine() {
                    this.lines.push({ debit: 0, credit: 0 });
                },
                removeLine(i) {
                    if (this.lines.length > 2) {
                        this.lines.splice(i, 1);
                        this.recalc();
                    }
                },
                recalc() {
                    this.totalDebit = this.lines.reduce((s, l) => s + (parseFloat(l.debit) || 0), 0);
                    this.totalCredit = this.lines.reduce((s, l) => s + (parseFloat(l.credit) || 0), 0);
                    this.balanced = Math.abs(this.totalDebit - this.totalCredit) < 0.01;
                },
            };
        }
    </script>
    @endpush
</x-erp-layout>
