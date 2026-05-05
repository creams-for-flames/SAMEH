<?php

use \Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\PermissionsMiddleware;
use App\Http\Middleware\AdminMiddleware;

Route::get('', function () {
    if (auth()->check())
        return redirect()->route('admin.dashboard');
    else
        return redirect()->route('login');
})->name('admin');
Route::namespace('App\Http\Controllers\Admin')->group(function () {
    Auth::routes(['register' => false]);
});
Route::name('admin.')->group(function () {
    Route::middleware(['auth', AdminMiddleware::class])->group(function () {
        Route::middleware([PermissionsMiddleware::class])->group(function () {
            /*resources*/
            Route::resources(
                [
                    'users' => \App\Http\Controllers\Admin\UsersController::class,
                    'categories' => \App\Http\Controllers\Admin\CategoriesController::class,
                    'posts' => \App\Http\Controllers\Admin\PostsController::class,
                    'files' => \App\Http\Controllers\Admin\FilesController::class,
                    'sliders' => \App\Http\Controllers\Admin\PostsController::class,
                    'pages' => \App\Http\Controllers\Admin\PagesController::class,
                    'recruitments' => \App\Http\Controllers\Admin\RecruitmentsController::class,
                    'roles' => \App\Http\Controllers\Admin\RolesController::class,
                    'sliders' => \App\Http\Controllers\Admin\SlidersController::class,
                    'projects' => \App\Http\Controllers\Admin\ProjectsController::class,
                    'clients' => \App\Http\Controllers\Admin\ClientsController::class,
                    'statistics' => \App\Http\Controllers\Admin\StatisticController::class,
                ]
            );
            Route::get('recruitments/{id}/applications', [\App\Http\Controllers\Admin\RecruitmentsController::class, 'index_applications'])->name('recruitments.index_applications');

            Route::resource('contacts', \App\Http\Controllers\Admin\ContactsController::class)->only('index', 'destroy');
            Route::resource('menus', \App\Http\Controllers\Admin\MenusController::class)->except('create', 'store', 'destroy');
            Route::resource('links', \App\Http\Controllers\Admin\LinksController::class)->except('index', 'create', 'store');
            Route::get('menus/{menu}/links/create', [\App\Http\Controllers\Admin\LinksController::class, 'create'])->name('links.create');
            Route::post('menus/{menu}/links', [\App\Http\Controllers\Admin\LinksController::class, 'store'])->name('links.store');
            Route::get('menus/{menu}/links', [\App\Http\Controllers\Admin\LinksController::class, 'index'])->name('links.index');
            Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'edit'])->name('settings.edit');
            Route::post('settings/update', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
            Route::get('dashboard', [\App\Http\Controllers\Admin\HomeController::class, 'dashboard'])->name('dashboard');
            Route::any('profile', [\App\Http\Controllers\Admin\AdminsController::class, 'profile'])->name('profile');
            Route::get('change-perpage/{class}/{val}', [\App\Http\Controllers\Admin\HomeController::class, 'changePerpage'])->where('val', '[0-9]+')->name('changePerpage');
            Route::post('sort/{class}', [\App\Http\Controllers\Admin\HomeController::class, 'sort'])->name('sort');
            Route::get('logout', [\App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('logout');
        });
    });
});
