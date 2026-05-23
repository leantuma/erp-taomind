<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(Response::HTTP_FORBIDDEN);
        }

        $allowed = [];
        foreach ($roles as $segment) {
            foreach (explode(',', $segment) as $role) {
                $allowed[] = trim($role);
            }
        }

        if (in_array($user->role->value, $allowed, true)) {
            return $next($request);
        }

        abort(Response::HTTP_FORBIDDEN);
    }
}
