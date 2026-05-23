<?php

namespace App\Http\Controllers;

use App\Enums\RouteVisitStatus;
use App\Models\RouteVisit;
use App\Models\SalesRoute;
use App\Models\Seller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerDashboardController extends Controller
{
    public function index(): View
    {
        $seller = Seller::query()->where('user_id', auth()->id())->first();

        return view('sellers.dashboard', compact('seller'));
    }

    public function todayRoute(): View
    {
        $seller = Seller::query()->where('user_id', auth()->id())->firstOrFail();
        $day = Carbon::now()->dayOfWeek;

        $routes = SalesRoute::query()
            ->where('seller_id', $seller->id)
            ->where('day_of_week', $day)
            ->with(['customers' => fn ($q) => $q->orderBy('route_customers.visit_order')])
            ->get();

        return view('routes.today', compact('seller', 'routes'));
    }

    public function quickOrder(Request $request): RedirectResponse
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
        ]);

        return redirect()->route('orders.show', $request->integer('order_id'));
    }

    public function recordVisit(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'route_customer_id' => ['required', 'exists:route_customers,id'],
            'status' => ['required', 'in:pending,visited,not_attended'],
            'notes' => ['nullable', 'string'],
        ]);

        $status = match ($data['status']) {
            'visited' => RouteVisitStatus::Visited,
            'not_attended' => RouteVisitStatus::NotAttended,
            default => RouteVisitStatus::Pending,
        };

        RouteVisit::query()->updateOrCreate(
            [
                'route_customer_id' => $data['route_customer_id'],
                'visit_date' => Carbon::now()->toDateString(),
            ],
            [
                'visited_at' => $status === RouteVisitStatus::Visited ? now() : null,
                'status' => $status,
                'notes' => $data['notes'] ?? null,
            ]
        );

        return back()->with('status', __('Visit saved.'));
    }
}
