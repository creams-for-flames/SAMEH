<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (app()->environment() == 'local') {
            DB::enableQueryLog();
        }
        app()->singleton('is_admin', function () {
            return request()->segment(1) == 'admin';
        });

        $router = app('router');
        $registrar = new \App\Routing\ResourceRegistrar($router);
        app()->bind(\Illuminate\Routing\ResourceRegistrar::class, function () use ($registrar) {
            return $registrar;
        });
    }
}
