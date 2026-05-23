<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return OrderResource::collection(Order::query()->with(['customer', 'seller'])->latest()->paginate(50));
    }

    public function show(Order $order): OrderResource
    {
        return new OrderResource($order->load(['items.product', 'customer', 'seller']));
    }
}
