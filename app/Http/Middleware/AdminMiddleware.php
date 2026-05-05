<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AdminMiddleware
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
        app()->singleton('admin_permissions', function () {
            $role = auth()->user()->role;
            $routes = $role ? $role->routes()->pluck('route')->toArray() : [];
            if ($routes) {
                $routes_permissions = [];
                foreach ($routes as $route)
                    Arr::set($routes_permissions, $route, 1);
                foreach ($routes_permissions['admin'] as $k => $r) {
                    if (Arr::get($routes_permissions, "admin.$k.create"))
                        Arr::set($routes_permissions, "admin.$k.store", 1);
                    if (Arr::get($routes_permissions, "admin.$k.edit"))
                        Arr::set($routes_permissions, "admin.$k.update", 1);
                }
                return $routes_permissions;
            }
            return [];
        });
        \View::share('user', auth()->user());
        return $next($request);
    }
}
