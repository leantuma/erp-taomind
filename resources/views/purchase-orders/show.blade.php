<x-erp-layout :title="$purchaseOrder->order_number">
    @include('partials.flash')

    <div class="max-w-4xl space-y-4">

        {{-- Encabezado --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Estado') }}</span>
                <span class="font-medium">{{ $purchaseOrder->status->value }}</span>
            </div>
            <div>
                <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Proveedor') }}</span>
                <span class="font-medium">{{ $purchaseOrder->supplier->name }}</span>
            </div>
            <div>
                <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('CUIT') }}</span>
                <span class="font-mono">{{ $purchaseOrder->supplier->cuit ?? '—' }}</span>
            </div>
            <div>
                <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Fecha') }}</span>
                <span>{{ $purchaseOrder->created_at->format('d/m/Y') }}</span>
            </div>
        </div>

        {{-- Factura del proveedor --}}
        @if ($purchaseOrder->invoice_type)
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-sm">
                <p class="font-semibold text-green-800 mb-2">{{ __('Factura registrada') }}</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <span class="block text-xs text-gray-500">{{ __('Tipo') }}</span>
                        <span class="font-medium">{{ $purchaseOrder->invoice_type->label() }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500">{{ __('N° Comprobante') }}</span>
                        <span class="font-mono">{{ $purchaseOrder->invoice_number }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500">{{ __('Neto gravado') }}</span>
                        <span class="font-mono">$ {{ number_format($purchaseOrder->net_amount, 2, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500">{{ __('IVA crédito fiscal') }}</span>
                        <span class="font-mono text-green-700">$ {{ number_format($purchaseOrder->iva_amount, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @else
            {{-- Formulario para registrar la factura --}}
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-5">
                <p class="text-sm font-semibold text-yellow-800 mb-3">
                    {{ __('Factura del proveedor no registrada') }} — {{ __('Ingrese los datos para que aparezca en el Libro IVA Compras.') }}
                </p>
                <form method="POST" action="{{ route('purchase-orders.invoice', $purchaseOrder) }}" class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div>
                        <x-input-label for="invoice_type" :value="__('Tipo de comprobante')" />
                        <select id="invoice_type" name="invoice_type" class="mt-1 block rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <option value="">— {{ __('Seleccionar') }} —</option>
                            @foreach ($invoiceTypes as $type)
                                <option value="{{ $type->value }}" {{ old('invoice_type') === $type->value ? 'selected' : '' }}>
                                    {{ $type->label() }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('invoice_type')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="invoice_number" :value="__('N° de comprobante')" />
                        <x-text-input id="invoice_number" name="invoice_number" type="text" class="mt-1 block"
                            :value="old('invoice_number')" placeholder="0001-00012345" required />
                        <x-input-error :messages="$errors->get('invoice_number')" class="mt-1" />
                    </div>
                    <x-primary-button class="mb-0.5">{{ __('Registrar Factura') }}</x-primary-button>
                </form>
            </div>
        @endif

        {{-- Totales IVA --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
            <div class="grid grid-cols-3 gap-4 text-sm">
                <div>
                    <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Neto (sin IVA)') }}</span>
                    <span class="font-mono text-base font-semibold">$ {{ number_format($purchaseOrder->net_amount, 2, ',', '.') }}</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('IVA crédito fiscal') }}</span>
                    <span class="font-mono text-base font-semibold text-green-700">$ {{ number_format($purchaseOrder->iva_amount, 2, ',', '.') }}</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-500 uppercase tracking-wide">{{ __('Total') }}</span>
                    <span class="font-mono text-base font-semibold text-indigo-700">$ {{ number_format($purchaseOrder->total, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-2">{{ __('Producto') }}</th>
                        <th class="px-4 py-2 text-right">{{ __('Cantidad') }}</th>
                        <th class="px-4 py-2 text-right">{{ __('Recibida') }}</th>
                        <th class="px-4 py-2 text-right">{{ __('Precio neto') }}</th>
                        <th class="px-4 py-2">{{ __('Alíc. IVA') }}</th>
                        <th class="px-4 py-2 text-right">{{ __('Subtotal') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchaseOrder->items as $item)
                        <tr class="border-t border-gray-100">
                            <td class="px-4 py-2">{{ $item->product->name }}</td>
                            <td class="px-4 py-2 text-right font-mono">{{ $item->quantity }}</td>
                            <td class="px-4 py-2 text-right font-mono">{{ $item->received_quantity }}</td>
                            <td class="px-4 py-2 text-right font-mono">$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                            <td class="px-4 py-2 text-xs text-gray-500">{{ $item->product->iva_rate?->label() ?? 'IVA 21%' }}</td>
                            <td class="px-4 py-2 text-right font-mono">$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('goods-receipts.create', $purchaseOrder) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm text-white hover:bg-indigo-700">
                {{ __('Recibir mercadería') }}
            </a>
            <a href="{{ route('purchase-orders.index') }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                {{ __('Volver') }}
            </a>
        </div>
    </div>
</x-erp-layout>
