<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(): View
    {
        $movements = StockMovement::query()->with('product')->latest()->paginate(30);

        return view('stock.movements', compact('movements'));
    }

    public function lowStock(): View
    {
        $products = Product::query()->active()->lowStock()->orderBy('name')->paginate(30);

        return view('stock.low-stock', compact('products'));
    }
}
