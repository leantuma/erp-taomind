<?php

namespace App\Http\Controllers;

use App\Models\SalesRoute;
use App\Models\Seller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesRouteController extends Controller
{
    public function index(): View
    {
        $routes = SalesRoute::query()->with('seller')->orderBy('day_of_week')->paginate(15);

        return view('sales-routes.index', compact('routes'));
    }

    public function create(): View
    {
        $sellers = Seller::query()->active()->orderBy('name')->get();

        return view('sales-routes.create', compact('sellers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'seller_id' => ['required', 'exists:sellers,id'],
            'name' => ['required', 'string', 'max:255'],
            'day_of_week' => ['required', 'integer', 'min:0', 'max:6'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        SalesRoute::query()->create($data);

        return redirect()->route('sales-routes.index')->with('status', __('Route created.'));
    }

    public function show(SalesRoute $salesRoute): View
    {
        $salesRoute->load(['seller', 'routeCustomers.customer']);

        return view('sales-routes.show', compact('salesRoute'));
    }

    public function edit(SalesRoute $salesRoute): View
    {
        $sellers = Seller::query()->active()->orderBy('name')->get();

        return view('sales-routes.edit', compact('salesRoute', 'sellers'));
    }

    public function update(Request $request, SalesRoute $salesRoute): RedirectResponse
    {
        $data = $request->validate([
            'seller_id' => ['required', 'exists:sellers,id'],
            'name' => ['required', 'string', 'max:255'],
            'day_of_week' => ['required', 'integer', 'min:0', 'max:6'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $salesRoute->update($data);

        return redirect()->route('sales-routes.index')->with('status', __('Route updated.'));
    }

    public function destroy(SalesRoute $salesRoute): RedirectResponse
    {
        $salesRoute->delete();

        return redirect()->route('sales-routes.index')->with('status', __('Route deleted.'));
    }

    public function attachCustomers(Request $request, SalesRoute $salesRoute): RedirectResponse
    {
        $data = $request->validate([
            'customer_ids' => ['required', 'array'],
            'customer_ids.*' => ['exists:customers,id'],
        ]);

        $sync = [];
        foreach ($data['customer_ids'] as $index => $customerId) {
            $sync[$customerId] = ['visit_order' => $index];
        }

        $salesRoute->customers()->sync($sync);

        return redirect()->route('sales-routes.show', $salesRoute)->with('status', __('Customers updated.'));
    }
}
