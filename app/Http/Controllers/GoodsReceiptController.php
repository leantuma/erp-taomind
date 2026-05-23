<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReceiveGoodsRequest;
use App\Models\PurchaseOrder;
use App\Services\PurchaseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GoodsReceiptController extends Controller
{
    public function __construct(
        protected PurchaseService $purchaseService
    ) {}

    public function create(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load('items.product');

        return view('purchase-orders.receive', compact('purchaseOrder'));
    }

    public function store(ReceiveGoodsRequest $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $lines = collect($request->validated('lines'))
            ->filter(fn (array $line): bool => bccomp((string) $line['quantity_received'], '0', 4) > 0)
            ->values()
            ->all();

        $this->purchaseService->receiveGoods(
            $purchaseOrder,
            $lines,
            $request->validated('notes')
        );

        return redirect()->route('purchase-orders.show', $purchaseOrder)->with('status', __('Goods received.'));
    }
}
