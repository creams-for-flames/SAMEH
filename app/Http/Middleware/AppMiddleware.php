<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AppMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        app()->singleton('settings', function () {
            return cache()->remember('settings', 60 * 24, function () {
                $data = \DB::table('settings')->get();
                $settings = [];
                foreach ($data as $r) {
                    Arr::set($settings, $r->key, $r->value);
                }
                if (@$settings['app']['copyright'])
                    $settings['app']['copyright'] = str_replace('[ThisYear]', date('Y'), $settings['app']['copyright']);
                return $settings;
            });
        });

        return $next($request);
    }
}
