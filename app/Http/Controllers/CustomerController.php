<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Models\PriceList;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = Customer::query()->with('priceList')->latest()->paginate(15);

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        $priceLists = PriceList::query()->active()->orderBy('name')->get();

        return view('customers.create', compact('priceLists'));
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        Customer::query()->create($data);

        return redirect()->route('customers.index')->with('status', __('Customer created.'));
    }

    public function show(Customer $customer): View
    {
        $customer->load(['orders' => fn ($q) => $q->latest()->limit(20), 'accountMovements' => fn ($q) => $q->latest()->limit(20)]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        $priceLists = PriceList::query()->active()->orderBy('name')->get();

        return view('customers.edit', compact('customer', 'priceLists'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $customer->update($data);

        return redirect()->route('customers.index')->with('status', __('Customer updated.'));
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('status', __('Customer deleted.'));
    }
}
