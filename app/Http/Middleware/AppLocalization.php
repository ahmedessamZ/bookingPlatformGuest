<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class AppLocalization
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure(Request): (Response|RedirectResponse) $next
     * @return Response|RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->header('Accept-Language')) {
            $request->header('Accept-Language', 'en');
        }

        app()->setLocale($request->header('Accept-Language') ?? 'en');
        Carbon::setLocale($request->header('Accept-Language') ?? 'en');

        $response = $next($request);
        $response->header('Content-type', "application/json");
        $response->header('Accept', "application/json");

        try {
            if (auth("api")->check()) {
                $me = auth("api")->user();
                $me->language = app()->getLocale();
                $me->save();
            }
        }catch (\Exception $exception) {
            Log::error($exception->getMessage());
        }

        return $response;
    }
}
