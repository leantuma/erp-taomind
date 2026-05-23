<?php

namespace App\Http\Controllers;

use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PriceListController extends Controller
{
    public function index(): View
    {
        $priceLists = PriceList::query()->orderBy('name')->paginate(15);

        return view('price-lists.index', compact('priceLists'));
    }

    public function create(): View
    {
        return view('price-lists.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_default' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_default'] = $request->boolean('is_default');
        $data['is_active'] = $request->boolean('is_active', true);

        PriceList::query()->create($data);

        return redirect()->route('price-lists.index')->with('status', __('Price list created.'));
    }

    public function show(PriceList $priceList): View
    {
        $priceList->load(['items.product']);
        $products = Product::query()->active()->orderBy('name')->get();

        return view('price-lists.show', compact('priceList', 'products'));
    }

    public function edit(PriceList $priceList): View
    {
        return view('price-lists.edit', compact('priceList'));
    }

    public function update(Request $request, PriceList $priceList): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_default' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_default'] = $request->boolean('is_default');
        $data['is_active'] = $request->boolean('is_active', true);

        $priceList->update($data);

        return redirect()->route('price-lists.index')->with('status', __('Price list updated.'));
    }

    public function destroy(PriceList $priceList): RedirectResponse
    {
        $priceList->delete();

        return redirect()->route('price-lists.index')->with('status', __('Price list deleted.'));
    }

    public function syncItem(Request $request, PriceList $priceList): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        PriceListItem::query()->updateOrCreate(
            [
                'price_list_id' => $priceList->id,
                'product_id' => $data['product_id'],
            ],
            ['price' => $data['price']]
        );

        return redirect()->route('price-lists.show', $priceList)->with('status', __('Price saved.'));
    }
}
