<?php

namespace App\Http\Controllers;

use App\Enums\AccountType;
use App\Http\Requests\StoreChartAccountRequest;
use App\Models\ChartAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChartAccountController extends Controller
{
    public function index(): View
    {
        $accounts = ChartAccount::query()
            ->with('parent')
            ->orderBy('code')
            ->get()
            ->groupBy(fn (ChartAccount $a): string => $a->type->label());

        return view('accounting.chart-accounts.index', compact('accounts'));
    }

    public function create(): View
    {
        $parents = ChartAccount::query()->orderBy('code')->get();
        $types = AccountType::cases();

        return view('accounting.chart-accounts.create', compact('parents', 'types'));
    }

    public function store(StoreChartAccountRequest $request): RedirectResponse
    {
        ChartAccount::query()->create($request->validated());

        return redirect()->route('accounting.chart-accounts.index')
            ->with('status', __('Account created.'));
    }

    public function edit(ChartAccount $chartAccount): View
    {
        $parents = ChartAccount::query()
            ->where('id', '!=', $chartAccount->id)
            ->orderBy('code')
            ->get();
        $types = AccountType::cases();

        return view('accounting.chart-accounts.edit', compact('chartAccount', 'parents', 'types'));
    }

    public function update(StoreChartAccountRequest $request, ChartAccount $chartAccount): RedirectResponse
    {
        $chartAccount->update($request->validated());

        return redirect()->route('accounting.chart-accounts.index')
            ->with('status', __('Account updated.'));
    }

    public function destroy(ChartAccount $chartAccount): RedirectResponse
    {
        if ($chartAccount->journalLines()->exists()) {
            return redirect()->route('accounting.chart-accounts.index')
                ->withErrors(__('Cannot delete account with journal entries.'));
        }

        $chartAccount->delete();

        return redirect()->route('accounting.chart-accounts.index')
            ->with('status', __('Account deleted.'));
    }
}
