<?php

namespace App\Http\Controllers;

use App\Models\RouteVisit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RouteVisitController extends Controller
{
    public function update(Request $request, RouteVisit $routeVisit): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $routeVisit->update($data);

        return back()->with('status', __('Visit updated.'));
    }
}
