<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSellerRequest;
use App\Http\Requests\UpdateSellerRequest;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SellerController extends Controller
{
    public function index(): View
    {
        $sellers = Seller::query()->with('user')->latest()->paginate(15);

        return view('sellers.index', compact('sellers'));
    }

    public function create(): View
    {
        $users = User::query()->orderBy('name')->get();

        return view('sellers.create', compact('users'));
    }

    public function store(StoreSellerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        Seller::query()->create($data);

        return redirect()->route('sellers.index')->with('status', __('Seller created.'));
    }

    public function show(Seller $seller): View
    {
        $seller->load(['salesRoutes', 'orders' => fn ($q) => $q->latest()->limit(20)]);

        return view('sellers.show', compact('seller'));
    }

    public function edit(Seller $seller): View
    {
        $users = User::query()->orderBy('name')->get();

        return view('sellers.edit', compact('seller', 'users'));
    }

    public function update(UpdateSellerRequest $request, Seller $seller): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $seller->update($data);

        return redirect()->route('sellers.index')->with('status', __('Seller updated.'));
    }

    public function destroy(Seller $seller): RedirectResponse
    {
        $seller->delete();

        return redirect()->route('sellers.index')->with('status', __('Seller deleted.'));
    }
}
