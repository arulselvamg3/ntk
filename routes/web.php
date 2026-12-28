<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/* ---------- Public website ---------- */
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/topic/{category}', 'topic')->name('topic');
    Route::get('/schemes', 'schemes')->name('schemes.index');
    Route::get('/schemes/{scheme}', 'scheme')->name('schemes.show');
    Route::get('/videos', 'videos')->name('videos.index');
    Route::get('/videos/{video}', 'video')->name('videos.show');
    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/leaders', 'leaders')->name('leaders');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/join', 'join')->name('join');
    Route::post('/messages', 'storeMessage')->middleware('throttle:6,1')->name('messages.store');
    Route::get('/p/{page}', 'page')->name('page');
});

Route::get('/lang/{locale}', function (string $locale) {
    session(['locale' => in_array($locale, ['ta', 'en']) ? $locale : 'ta']);

    return back();
})->name('lang');

/* ---------- Admin CMS ---------- */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('admin')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('password', [Admin\AuthController::class, 'editPassword'])->name('password');
        Route::put('password', [Admin\AuthController::class, 'updatePassword'])->name('password.update');

        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::resource('schemes', Admin\SchemeController::class)->except('show');
        Route::resource('videos', Admin\VideoController::class)->except('show');
        Route::resource('albums', Admin\AlbumController::class)->except('show');
        Route::resource('gallery', Admin\GalleryController::class)->except(['show', 'create']);
        Route::resource('pages', Admin\PageController::class)->except('show');
        Route::resource('leaders', Admin\LeaderController::class)->except('show');
        Route::resource('messages', Admin\MessageController::class)->only(['index', 'show', 'destroy']);

        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        // User access control (each route is checked against the user's role by the "admin" middleware)
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::resource('roles', Admin\RoleController::class)->except('show');
        Route::get('activity', [Admin\ActivityController::class, 'index'])->name('activity');
    });
});
