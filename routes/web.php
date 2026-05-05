<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\PostsController;
use \App\Http\Controllers\HomeController;
use App\Http\Middleware\Localization;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\RecruitmentsController;
use App\Http\Controllers\ProjectsController;

Route::group(['middleware' => Localization::class], function () {
    $locales_available = ['ar', 'en'];
    $current_local = request()->segment(1);
    if (!in_array($current_local, $locales_available)) {
        $current_local = '';
    }

    Route::prefix($current_local)->group(function () {
        Route::get('lang/{id}', function ($id) {
            $locale = $id;
            $previous_locale = 'ar';
            if ($locale == 'ar') {
                $previous_locale = 'en';
            }

            if ($previous_locale == 'ar') {
                $locale = 'en';
            }

            $path = parse_url(url()->previous());
            if (isset($path['path'])) {
                $path = parse_url(url()->previous())['path'];

            } else {
                $path = '';

            }
            $path = str_replace(['/ar', '/en'], ['', ''], $path);
            $previous_url = $locale . $path;
            App::setLocale($locale);
            if (in_array($path, ['/lang', 'lang']))
                $previous_url = $locale;

            return redirect($previous_url)->withCookie(cookie()->forever('locale', $locale));
        })->name('lang.switch')->where(['id' => '[a-z]+']);

        Route::get('/', [HomeController::class, 'index'])->name('home');
        /*PostsController*/
        Route::get('p/{id}', [PostsController::class, 'short_cut'])->name('post.short_url');
        Route::get('post/{id}/{slug?}', [PostsController::class, 'show'])->name('post');
        Route::get('posts/{id}/{slug?}', [PostsController::class, 'category'])->name('post_category');
        /*PagesController*/
        Route::get('page/{id}/{slug?}', [PagesController::class, 'show'])->name('page');
        Route::get('project/{id}/{slug?}', [ProjectsController::class, 'show'])->name('project');
        Route::get('projects', [ProjectsController::class, 'index'])->name('projects');
        Route::post('subscribe', [HomeController::class, 'subscribe'])->name('subscribe');
        Route::any('contact', [HomeController::class, 'contact'])->name('contact');
        Route::get('recruitments', [RecruitmentsController::class, 'index'])->name('recruitments');
        Route::get('recruitments/{id}/application', [RecruitmentsController::class, 'create'])->name('recruitments.application.create');
        Route::post('recruitments/{id}/application/store', [RecruitmentsController::class, 'store'])->name('recruitments.application.store');
        foreach (\App\Models\Page::whereNotNull('url')->get() as $p)
            Route::get($p->url, [PagesController::class, 'show']);
        Route::get('home', function () {
            return redirect('/');
        });
    });
});
