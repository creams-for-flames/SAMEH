<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Arr;

class PermissionsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!has_permission($request->route()->getName()) && auth()->user()->type != 'developer')
            abort(401);
        return $next($request);
    }
}
