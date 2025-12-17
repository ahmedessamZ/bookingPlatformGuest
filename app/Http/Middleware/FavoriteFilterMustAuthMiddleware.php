<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FavoriteFilterMustAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (($request->filters['is_favorite'] ?? null) == 1 || ($request->filters['recently_viewed'] ?? null) == 1) {
            if (!auth('api')->check()) {
                return response()->json(['message'=>'Unauthenticated.'], 401);
            }
        }
        return $next($request);
    }
}
