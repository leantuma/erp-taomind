<?php

namespace App\Http\Controllers;

use App\Enums\WithholdingType;
use App\Http\Requests\StoreTaxWithholdingRequest;
use App\Models\TaxWithholding;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaxWithholdingController extends Controller
{
    public function index(): View
    {
        $withholdings = TaxWithholding::query()
            ->latest('withholding_date')
            ->paginate(20);

        $totalReceived = TaxWithholding::query()->received()->sum('amount');
        $totalApplied = TaxWithholding::query()->applied()->sum('amount');

        return view('accounting.tax-withholdings.index', compact('withholdings', 'totalReceived', 'totalApplied'));
    }

    public function create(): View
    {
        $types = WithholdingType::cases();

        return view('accounting.tax-withholdings.create', compact('types'));
    }

    public function store(StoreTaxWithholdingRequest $request): RedirectResponse
    {
        TaxWithholding::query()->create($request->validated());

        return redirect()->route('accounting.tax-withholdings.index')
            ->with('status', __('Withholding recorded.'));
    }

    public function show(TaxWithholding $taxWithholding): View
    {
        return view('accounting.tax-withholdings.show', compact('taxWithholding'));
    }

    public function destroy(TaxWithholding $taxWithholding): RedirectResponse
    {
        $taxWithholding->delete();

        return redirect()->route('accounting.tax-withholdings.index')
            ->with('status', __('Withholding deleted.'));
    }
}
