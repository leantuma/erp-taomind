@php
    use App\Enums\UserRole;
    $role = auth()->user()->role;
    $isAdmin = $role === UserRole::Admin;
    $isSeller = $role === UserRole::Seller;
    $isPurchases = $role === UserRole::Purchases;
    $showPurchasing = $isAdmin || $isPurchases;
    $showSales = $isAdmin || $isSeller;
@endphp

<x-erp-layout :title="__('Home')" :subtitle="__('Quick snapshot to operate with less noise.')">
    @include('partials.flash')

    {{-- Quick actions --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 mb-8">
        @if ($showSales)
            <a href="{{ route('orders.create') }}" class="group flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-sky-200 hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="font-semibold text-gray-900">{{ __('New sale') }}</span>
                    <span class="mt-1 block text-sm text-gray-500">{{ __('Create an order for a customer.') }}</span>
                </span>
                <svg class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-0.5 group-hover:text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        @endif

        @if ($showPurchasing)
            <a href="{{ route('purchase-orders.create') }}" class="group flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-amber-200 hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z" /></svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="font-semibold text-gray-900">{{ __('New purchase order') }}</span>
                    <span class="mt-1 block text-sm text-gray-500">{{ __('Register incoming purchases from suppliers.') }}</span>
                </span>
                <svg class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-0.5 group-hover:text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        @endif

        @if ($showPurchasing)
            <a href="{{ route('products.index') }}" class="group flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-emerald-200 hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="font-semibold text-gray-900">{{ __('Catalog') }}</span>
                    <span class="mt-1 block text-sm text-gray-500">{{ __('Review products, prices, and stock levels.') }}</span>
                </span>
                <svg class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-0.5 group-hover:text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        @elseif ($isSeller)
            <a href="{{ route('seller.today-route') }}" class="group flex items-start gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-emerald-200 hover:shadow-md">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75H15M9 12h6m-6 4.5h6M4.5 19.5h15a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H4.5A1.5 1.5 0 003 6v12a1.5 1.5 0 001.5 1.5z" /></svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="font-semibold text-gray-900">{{ __('Today route') }}</span>
                    <span class="mt-1 block text-sm text-gray-500">{{ __('See stops and visits for today.') }}</span>
                </span>
                <svg class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-0.5 group-hover:text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        @endif
    </div>

    {{-- Quick summary --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 mb-6">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <p class="text-sm font-medium text-gray-500">{{ __('Customer collections (month)') }}</p>
                <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-500" title="{{ __('Inflow') }}"></span>
            </div>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-gray-900">{{ number_format($cashIn, 2) }}</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <p class="text-sm font-medium text-gray-500">{{ __('Critical stock') }}</p>
                <span class="h-2 w-2 shrink-0 rounded-full {{ $criticalStockCount > 0 ? 'bg-amber-400' : 'bg-emerald-500' }}"></span>
            </div>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-gray-900">{{ $criticalStockCount }}</p>
            <div class="mt-4">
                @if ($isAdmin)
                    <a href="{{ route('stock.low-stock') }}" class="inline-flex items-center gap-1 text-sm font-medium text-sky-700 hover:text-sky-900">
                        {{ __('Open') }}
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                @elseif ($isPurchases)
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-sky-700 hover:text-sky-900">
                        {{ __('Open') }}
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                @endif
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            @if ($showPurchasing)
                <p class="text-sm font-medium text-gray-500">{{ __('Supplier balance to cover') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-gray-900">{{ number_format($supplierDebt, 2) }}</p>
                <div class="mt-4">
                    <a href="{{ route('supplier-payments.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-sky-700 hover:text-sky-900">
                        {{ __('Open') }}
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                </div>
            @else
                <p class="text-sm font-medium text-gray-500">{{ __('Sales (month)') }}</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-gray-900">{{ number_format($salesTotal, 2) }}</p>
                <div class="mt-4">
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-sky-700 hover:text-sky-900">
                        {{ __('Open') }}
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                </div>
            @endif
        </div>
    </div>

    @if ($criticalStockCount > 0 && ($isAdmin || $isPurchases))
        <div class="mb-8 flex flex-col gap-3 rounded-xl border border-amber-200/80 bg-amber-50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3 text-sm text-amber-950">
                <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                <span>
                    {{ __(':count products need attention (critical stock).', ['count' => $criticalStockCount]) }}
                </span>
            </div>
            @if ($isAdmin)
                <a href="{{ route('stock.low-stock') }}" class="shrink-0 text-sm font-medium text-amber-900 underline-offset-2 hover:underline">{{ __('Open') }}</a>
            @else
                <a href="{{ route('products.index') }}" class="shrink-0 text-sm font-medium text-amber-900 underline-offset-2 hover:underline">{{ __('Open') }}</a>
            @endif
        </div>
    @endif

    @if ($showPurchasing)
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-8">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-gray-600">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m0-12h9.75m-9.75 0a1.125 1.125 0 00-1.125 1.125v.75m12 0h-.375c-.621 0-1.125.504-1.125 1.125v9.75c0 .621.504 1.125 1.125 1.125h.375m0-12H9.75m0 0H6.375c-.621 0-1.125.504-1.125 1.125v9.75c0 .621.504 1.125 1.125 1.125h2.25M9.75 0H3.375A1.125 1.125 0 002.25 1.125v17.25c0 .621.504 1.125 1.125 1.125h15.75c.621 0 1.125-.504 1.125-1.125V9.75M9.75 0c.621 0 1.125.504 1.125 1.125v4.5" /></svg>
                        </span>
                        <h2 class="font-semibold text-gray-900">{{ __('Supplier balances') }}</h2>
                    </div>
                    <a href="{{ route('suppliers.index') }}" class="text-sm font-medium text-sky-700 hover:text-sky-900">{{ __('View suppliers') }}</a>
                </div>
                @if ($suppliersWithBalance->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('No supplier balances to show.') }}</p>
                @else
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($suppliersWithBalance as $supplier)
                            <div class="rounded-lg border border-gray-100 bg-gray-50/80 px-3 py-2">
                                <p class="truncate text-xs font-medium text-gray-500" title="{{ $supplier->name }}">{{ $supplier->name }}</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">{{ number_format((float) $supplier->balance, 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="rounded-xl border-t-4 border-t-emerald-500 border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex items-start justify-between gap-3">
                    <h2 class="font-semibold text-gray-900">{{ __('Critical stock') }}</h2>
                    @if ($isAdmin)
                        <a href="{{ route('stock.low-stock') }}" class="text-sm font-medium text-sky-700 hover:text-sky-900">{{ __('View low stock') }}</a>
                    @else
                        <a href="{{ route('products.index') }}" class="text-sm font-medium text-sky-700 hover:text-sky-900">{{ __('View products') }}</a>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-3 mb-5">
                    <div class="rounded-lg border border-gray-100 bg-red-50/60 px-4 py-3">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-red-500"></span>
                            <span class="text-xs font-medium uppercase tracking-wide text-gray-600">{{ __('Out of stock') }}</span>
                        </div>
                        <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $outOfStockCount }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-100 bg-amber-50/60 px-4 py-3">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            <span class="text-xs font-medium uppercase tracking-wide text-gray-600">{{ __('Below minimum') }}</span>
                        </div>
                        <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $belowMinimumCount }}</p>
                    </div>
                </div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-2">{{ __('Up next') }}</p>
                @if ($lowStock->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('No low-stock products.') }}</p>
                @else
                    <ul class="divide-y divide-gray-100 rounded-lg border border-gray-100 overflow-hidden">
                        @foreach ($lowStock as $p)
                            <li class="flex flex-wrap items-center justify-between gap-2 bg-white px-3 py-2.5 text-sm">
                                <span class="font-medium text-gray-900">{{ $p->name }}</span>
                                @if ((float) $p->stock <= 0)
                                    <span class="rounded-md bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">{{ __('Out of stock') }}</span>
                                @else
                                    <span class="rounded-md bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-900">{{ __('Below minimum') }}</span>
                                @endif
                                <span class="w-full text-xs text-gray-500 sm:w-auto sm:text-right">{{ __('Stock') }}: {{ $p->stock }} · {{ __('Min') }}: {{ $p->min_stock }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm" x-data="{ full: false }">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-900">{{ __('Month detail') }}</h2>
                <p class="text-sm text-gray-500">{{ __('Charts and extra KPIs for the current month.') }}</p>
            </div>
            <div class="inline-flex rounded-lg border border-gray-200 bg-gray-50 p-1 text-xs font-medium">
                <button type="button" @click="full = false" :class="!full ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600'" class="rounded-md px-3 py-1.5">{{ __('Simple') }}</button>
                <button type="button" @click="full = true; $nextTick(() => window.initErpDashboardCharts && window.initErpDashboardCharts())" :class="full ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600'" class="rounded-md px-3 py-1.5">{{ __('Full') }}</button>
            </div>
        </div>

        <div x-show="!full" class="mt-4 text-sm text-gray-500" x-cloak>
            {{ __('Turn on “Full” to see charts and the full indicator grid.') }}
        </div>

        <div x-show="full" x-transition.opacity class="mt-6 space-y-8" x-cloak>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4">
                    <p class="text-sm text-gray-500">{{ __('Sales (month)') }}</p>
                    <p class="text-xl font-semibold text-gray-900">{{ number_format($salesTotal, 2) }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4">
                    <p class="text-sm text-gray-500">{{ __('Purchases (month)') }}</p>
                    <p class="text-xl font-semibold text-gray-900">{{ number_format($purchasesTotal, 2) }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4">
                    <p class="text-sm text-gray-500">{{ __('Gross margin') }}</p>
                    <p class="text-xl font-semibold text-gray-900">{{ number_format($grossMargin, 2) }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4">
                    <p class="text-sm text-gray-500">{{ __('Stock rotation') }}</p>
                    <p class="text-xl font-semibold text-gray-900">{{ $stockRotation }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4">
                    <p class="text-sm text-gray-500">{{ __('Customer debt') }}</p>
                    <p class="text-xl font-semibold text-gray-900">{{ number_format($customerDebt, 2) }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4">
                    <p class="text-sm text-gray-500">{{ __('Supplier debt') }}</p>
                    <p class="text-xl font-semibold text-gray-900">{{ number_format($supplierDebt, 2) }}</p>
                </div>
                <div class="rounded-lg border border-gray-100 bg-gray-50/50 p-4">
                    <p class="text-sm text-gray-500">{{ __('Purchases + expenses (month)') }}</p>
                    <p class="text-xl font-semibold text-gray-900">{{ number_format($cashOutPurchases + $cashOutExpenses, 2) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-lg border border-gray-100 p-4">
                    <h3 class="font-semibold mb-4 text-gray-900">{{ __('Sales vs purchases') }}</h3>
                    <canvas id="chartSalesPurchases" height="160"></canvas>
                </div>
                <div class="rounded-lg border border-gray-100 p-4">
                    <h3 class="font-semibold mb-4 text-gray-900">{{ __('Top products') }}</h3>
                    <canvas id="chartTopProducts" height="160"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-lg border border-gray-100 p-4">
                    <h3 class="font-semibold mb-4 text-gray-900">{{ __('Low stock') }}</h3>
                    <table class="min-w-full text-sm">
                        <thead><tr class="text-left border-b border-gray-200"><th class="py-2">{{ __('Product') }}</th><th>{{ __('Stock') }}</th><th>{{ __('Min') }}</th></tr></thead>
                        <tbody>
                            @foreach ($lowStock as $p)
                                <tr class="border-b border-gray-100"><td class="py-2">{{ $p->name }}</td><td>{{ $p->stock }}</td><td>{{ $p->min_stock }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="rounded-lg border border-gray-100 p-4">
                    <h3 class="font-semibold mb-4 text-gray-900">{{ __('Suppliers with balance (terms)') }}</h3>
                    <table class="min-w-full text-sm">
                        <thead><tr class="text-left border-b border-gray-200"><th class="py-2">{{ __('Supplier') }}</th><th>{{ __('Balance') }}</th><th>{{ __('Terms (days)') }}</th></tr></thead>
                        <tbody>
                            @foreach ($overdueSuppliers as $s)
                                <tr class="border-b border-gray-100"><td class="py-2">{{ $s->name }}</td><td>{{ number_format($s->balance, 2) }}</td><td>{{ $s->payment_terms_days }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        window.initErpDashboardCharts = function () {
            const salesLabels = @json($salesByDay->keys());
            const salesData = @json($salesByDay->values());
            const purchasesData = @json($purchasesByDay->values());
            const barEl = document.getElementById('chartSalesPurchases');
            const doughEl = document.getElementById('chartTopProducts');
            if (!barEl || !doughEl || typeof Chart === 'undefined') {
                return;
            }
            if (barEl.dataset.initialized === '1') {
                return;
            }
            barEl.dataset.initialized = '1';
            doughEl.dataset.initialized = '1';
            new Chart(barEl, {
                type: 'bar',
                data: {
                    labels: salesLabels,
                    datasets: [
                        { label: @json(__('Sales')), data: salesData, backgroundColor: 'rgba(14, 165, 233, 0.55)' },
                        { label: @json(__('Purchases')), data: purchasesData, backgroundColor: 'rgba(16, 185, 129, 0.55)' },
                    ],
                },
                options: { responsive: true, scales: { x: { stacked: false }, y: { beginAtZero: true } } },
            });
            new Chart(doughEl, {
                type: 'doughnut',
                data: {
                    labels: @json($topProducts->map(fn ($i) => optional($i->product)->name ?? '?')),
                    datasets: [{ data: @json($topProducts->pluck('qty_sold')), backgroundColor: ['#0ea5e9','#10b981','#f59e0b','#ef4444','#6366f1','#14b8a6','#f97316','#8b5cf6','#ec4899','#22c55e'] }],
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } },
            });
        };
    </script>
    @endpush
</x-erp-layout>
