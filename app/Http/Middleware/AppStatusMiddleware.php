<?php

namespace App\Http\Middleware;

use Closure;

class AppStatusMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (settings('app.status') or auth()->check())
            return $next($request);
        else
            return response()->view('front.wait');
    }
}
