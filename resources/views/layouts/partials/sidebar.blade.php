@php
    use App\Enums\UserRole;
    $role = auth()->user()?->role;
    $isAdmin = $role === UserRole::Admin;
    $isSeller = $role === UserRole::Seller;
    $isPurchases = $role === UserRole::Purchases;

    $item = fn (string ...$patterns) => request()->routeIs(...$patterns)
        ? 'bg-sky-50 text-sky-700 font-medium'
        : 'text-gray-700 hover:bg-gray-100';

    $catalogOpen = request()->routeIs('products.*', 'categories.*', 'price-lists.*');
    $salesOpen = request()->routeIs('orders.*', 'customer-payments.*');
    $purchasingOpen = request()->routeIs('suppliers.*', 'purchase-orders.*', 'goods-receipts.*', 'supplier-payments.*');
    $peopleOpen = request()->routeIs('customers.*', 'sellers.*', 'sales-routes.*');
    $stockFinanceOpen = request()->routeIs('stock.*', 'accounting.*', 'expenses.*');
    $accountingOpen = request()->routeIs('accounting.*');
@endphp

<aside class="w-64 shrink-0 bg-white border-r border-gray-200 min-h-screen flex flex-col shadow-sm">
    <div class="p-5 border-b border-gray-100">
        <a href="{{ route('dashboard') }}" class="font-semibold text-lg text-gray-900 tracking-tight">{{ config('app.name') }}</a>
        <p class="text-xs text-gray-500 mt-1">{{ __('ERP Distribution') }}</p>
    </div>
    <nav class="flex-1 p-3 space-y-0.5 text-sm overflow-y-auto">
        <p class="px-3 pt-2 pb-2 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">{{ __('Operation') }}</p>

        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 {{ $item('dashboard') }}">
            <svg class="h-5 w-5 shrink-0 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
            {{ __('Home') }}
        </a>

        @if ($isAdmin || $isPurchases)
            <div x-data="{ open: {{ $catalogOpen ? 'true' : 'false' }} }" class="space-y-0.5">
                <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-gray-700 hover:bg-gray-100">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                        {{ __('Catalog') }}
                    </span>
                    <svg class="h-4 w-4 shrink-0 text-gray-400 transition-transform" :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
                <div x-show="open" x-transition class="space-y-0.5 pl-2 border-l border-gray-100 ml-4" x-cloak>
                    <a href="{{ route('products.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('products.*') }}">{{ __('Products') }}</a>
                    <a href="{{ route('categories.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('categories.*') }}">{{ __('Categories') }}</a>
                    <a href="{{ route('price-lists.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('price-lists.*') }}">{{ __('Price lists') }}</a>
                </div>
            </div>
        @endif

        @if ($isAdmin || $isSeller)
            <div x-data="{ open: {{ $salesOpen ? 'true' : 'false' }} }" class="space-y-0.5">
                <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-gray-700 hover:bg-gray-100">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3H15a3 3 0 00-3-3m-6.75-3.375h18M3.75 4.5h15M9 12h.008v.008H9V12z" /></svg>
                        {{ __('Sales') }}
                    </span>
                    <svg class="h-4 w-4 shrink-0 text-gray-400 transition-transform" :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
                <div x-show="open" x-transition class="space-y-0.5 pl-2 border-l border-gray-100 ml-4" x-cloak>
                    <a href="{{ route('orders.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('orders.*') }}">{{ __('Orders') }}</a>
                    <a href="{{ route('customer-payments.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('customer-payments.*') }}">{{ __('Customer payments') }}</a>
                </div>
            </div>
        @endif

        @if ($isAdmin || $isPurchases)
            <div x-data="{ open: {{ $purchasingOpen ? 'true' : 'false' }} }" class="space-y-0.5">
                <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-gray-700 hover:bg-gray-100">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                        {{ __('Purchasing') }}
                    </span>
                    <svg class="h-4 w-4 shrink-0 text-gray-400 transition-transform" :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
                <div x-show="open" x-transition class="space-y-0.5 pl-2 border-l border-gray-100 ml-4" x-cloak>
                    <a href="{{ route('suppliers.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('suppliers.*') }}">{{ __('Suppliers') }}</a>
                    <a href="{{ route('purchase-orders.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('purchase-orders.*', 'goods-receipts.*') }}">{{ __('Purchase orders') }}</a>
                    <a href="{{ route('supplier-payments.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('supplier-payments.*') }}">{{ __('Supplier payments') }}</a>
                </div>
            </div>
        @endif

        @if ($isSeller)
            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 {{ $item('seller.*') }}">
                <svg class="h-5 w-5 shrink-0 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                {{ __('Seller dashboard') }}
            </a>
        @endif

        @if ($isAdmin)
            <p class="px-3 pt-5 pb-2 text-[11px] font-semibold text-gray-400 uppercase tracking-wider">{{ __('System') }}</p>

            <div x-data="{ open: {{ $peopleOpen ? 'true' : 'false' }} }" class="space-y-0.5">
                <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-gray-700 hover:bg-gray-100">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                        {{ __('People') }}
                    </span>
                    <svg class="h-4 w-4 shrink-0 text-gray-400 transition-transform" :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
                <div x-show="open" x-transition class="space-y-0.5 pl-2 border-l border-gray-100 ml-4" x-cloak>
                    <a href="{{ route('customers.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('customers.*') }}">{{ __('Customers') }}</a>
                    <a href="{{ route('sellers.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('sellers.*') }}">{{ __('Sellers') }}</a>
                    <a href="{{ route('sales-routes.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('sales-routes.*') }}">{{ __('Routes') }}</a>
                </div>
            </div>

            <div x-data="{ open: {{ $stockFinanceOpen ? 'true' : 'false' }} }" class="space-y-0.5">
                <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-gray-700 hover:bg-gray-100">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        {{ __('Stock & finance') }}
                    </span>
                    <svg class="h-4 w-4 shrink-0 text-gray-400 transition-transform" :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
                <div x-show="open" x-transition class="space-y-0.5 pl-2 border-l border-gray-100 ml-4" x-cloak>
                    <a href="{{ route('stock.movements') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('stock.*') }}">{{ __('Stock movements') }}</a>
                    <a href="{{ route('expenses.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('expenses.*') }}">{{ __('Expenses') }}</a>

                    <div x-data="{ open: {{ $accountingOpen ? 'true' : 'false' }} }" class="space-y-0.5">
                        <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-1.5 text-left text-sm text-gray-700 hover:bg-gray-100">
                            <span>{{ __('Contabilidad') }}</span>
                            <svg class="h-3 w-3 shrink-0 text-gray-400 transition-transform" :class="{ 'rotate-90': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                        </button>
                        <div x-show="open" x-transition class="space-y-0.5 pl-2 border-l border-gray-100 ml-3" x-cloak>
                            <a href="{{ route('accounting.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.index') }}">{{ __('Resumen') }}</a>
                            <a href="{{ route('accounting.journal.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.journal.*') }}">{{ __('Libro Diario') }}</a>
                            <a href="{{ route('accounting.chart-accounts.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.chart-accounts.*') }}">{{ __('Plan de Cuentas') }}</a>
                            <a href="{{ route('accounting.iva-ventas') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.iva-ventas') }}">{{ __('IVA Ventas') }}</a>
                            <a href="{{ route('accounting.iva-compras') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.iva-compras') }}">{{ __('IVA Compras') }}</a>
                            <a href="{{ route('accounting.tax-withholdings.index') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.tax-withholdings.*') }}">{{ __('Retenciones') }}</a>
                            <a href="{{ route('accounting.profit-loss') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.profit-loss') }}">{{ __('Est. Resultados') }}</a>
                            <a href="{{ route('accounting.balance') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.balance') }}">{{ __('Balance') }}</a>
                            <a href="{{ route('accounting.cash-flow') }}" class="block rounded-lg px-3 py-1.5 text-sm {{ $item('accounting.cash-flow') }}">{{ __('Flujo de Caja') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </nav>
</aside>
