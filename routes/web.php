<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\KnowledgeController;
use App\Http\Controllers\Portal;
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

/* ---------- Installable apps (PWA) ---------- */
Route::get('/app/{app}.webmanifest', [\App\Http\Controllers\PwaController::class, 'manifest'])->whereIn('app', ['portal', 'admin'])->name('pwa.manifest');

/* ---------- Knowledge base (public articles; cadre-only articles need a portal sign-in) ---------- */
Route::get('/knowledge', [KnowledgeController::class, 'index'])->name('knowledge.index');
Route::get('/knowledge/{article}', [KnowledgeController::class, 'show'])->name('knowledge.show');

/* ---------- IT Wing cadre portal ---------- */
Route::prefix('portal')->name('portal.')->group(function () {
    Route::middleware('guest:cadre')->group(function () {
        Route::get('register', [Portal\AuthController::class, 'showRegister'])->name('register');
        Route::post('register', [Portal\AuthController::class, 'register'])->middleware('throttle:5,10')->name('register.store');
        Route::get('login', [Portal\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Portal\AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
        Route::get('forgot-password', [Portal\PasswordController::class, 'request'])->name('password.request');
        Route::post('forgot-password', [Portal\PasswordController::class, 'email'])->middleware('throttle:5,10')->name('password.email');
        Route::get('reset-password/{token}', [Portal\PasswordController::class, 'edit'])->name('password.reset');
        Route::post('reset-password', [Portal\PasswordController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
    });
    Route::post('logout', [Portal\AuthController::class, 'logout'])->name('logout');

    Route::middleware('cadre')->group(function () {
        Route::get('/', Portal\DashboardController::class)->name('dashboard');

        Route::get('library', [Portal\LibraryController::class, 'index'])->name('library');
        Route::get('library/calendar', [Portal\LibraryController::class, 'calendar'])->name('library.calendar');
        Route::get('library/{resource}', [Portal\LibraryController::class, 'show'])->name('library.show');
        Route::get('library/{resource}/download', [Portal\LibraryController::class, 'download'])->name('library.download');
        Route::get('library/{resource}/go', [Portal\LibraryController::class, 'go'])->name('library.go');
        Route::get('library/{resource}/original', [Portal\LibraryController::class, 'original'])->name('library.original');
        Route::get('library/{resource}/save', [Portal\LibraryController::class, 'save'])->middleware('throttle:10,1')->name('library.save');
        Route::get('library/{resource}/share/{platform}', [Portal\LibraryController::class, 'share'])->whereIn('platform', ['whatsapp', 'facebook', 'x', 'telegram'])->name('library.share');
        Route::post('library/{resource}/shared', [Portal\LibraryController::class, 'shared'])->middleware('throttle:30,1')->name('library.shared');
        Route::post('library/{resource}/post', [Portal\LibraryController::class, 'post'])->middleware('throttle:10,1')->name('library.post');
        Route::get('feed', [Portal\FeedController::class, 'index'])->name('feed');

        Route::get('forum', [Portal\ForumController::class, 'index'])->name('forum');
        Route::get('updates', [Portal\ForumController::class, 'updates'])->name('updates');
        Route::get('forum/new', [Portal\ForumController::class, 'create'])->name('forum.create');
        Route::post('forum', [Portal\ForumController::class, 'store'])->middleware('throttle:6,1')->name('forum.store');
        Route::get('forum/b/{board}', [Portal\ForumController::class, 'board'])->name('forum.board');
        Route::get('forum/t/{thread}', [Portal\ForumController::class, 'thread'])->name('forum.thread');
        Route::post('forum/t/{thread}/reply', [Portal\ForumController::class, 'reply'])->middleware('throttle:12,1')->name('forum.reply');
        Route::post('forum/flag/{type}/{id}', [Portal\ForumController::class, 'flag'])->middleware('throttle:10,1')->whereIn('type', ['thread', 'reply'])->name('forum.flag');
        Route::delete('forum/{type}/{id}', [Portal\ForumController::class, 'destroy'])->whereIn('type', ['thread', 'reply'])->name('forum.destroy');
        Route::post('forum/t/{thread}/moderate', [Portal\ForumController::class, 'moderate'])->name('forum.moderate');
        Route::post('forum/r/{reply}/hide', [Portal\ForumController::class, 'hideReply'])->name('forum.reply.hide');

        Route::get('cadres', [Portal\CadreController::class, 'index'])->name('cadres');

        Route::get('suggestions', [Portal\SuggestionController::class, 'index'])->name('suggestions');
        Route::post('suggestions', [Portal\SuggestionController::class, 'store'])->middleware('throttle:5,10')->name('suggestions.store');

        Route::get('profile', [Portal\ProfileController::class, 'edit'])->name('profile');
        Route::put('profile', [Portal\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [Portal\ProfileController::class, 'password'])->name('profile.password');

        Route::post('push/subscribe', [Portal\PushController::class, 'subscribe'])->middleware('throttle:20,1')->name('push.subscribe');
        Route::post('push/unsubscribe', [Portal\PushController::class, 'unsubscribe'])->name('push.unsubscribe');
    });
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
        Route::get('banner', [Admin\BannerController::class, 'index'])->name('banner.index');
        Route::put('banner', [Admin\BannerController::class, 'update'])->name('banner.update');
        Route::get('mail', [Admin\MailController::class, 'index'])->name('mail.index');
        Route::put('mail', [Admin\MailController::class, 'update'])->name('mail.update');
        Route::get('push', [Admin\PushController::class, 'index'])->name('push.index');
        Route::put('push', [Admin\PushController::class, 'update'])->name('push.update');
        Route::post('push/send', [Admin\PushController::class, 'send'])->middleware('throttle:10,1')->name('push.send');
        Route::post('push/test', [Admin\PushController::class, 'test'])->middleware('throttle:6,1')->name('push.test');
        Route::post('push/subscribe', [Admin\PushController::class, 'subscribe'])->middleware('throttle:20,1')->name('push.subscribe');
        Route::post('push/unsubscribe', [Admin\PushController::class, 'unsubscribe'])->name('push.unsubscribe');
        Route::post('mail/test', [Admin\MailController::class, 'test'])->middleware('throttle:6,1')->name('mail.test');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        // User access control (each route is checked against the user's role by the "admin" middleware)
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::resource('roles', Admin\RoleController::class)->except('show');
        Route::get('activity', [Admin\ActivityController::class, 'index'])->name('activity');
        // Super admin only: these method names are not in Access::METHOD_ACTION, so they map to "*"
        Route::delete('activity/{log}', [Admin\ActivityController::class, 'purge'])->whereNumber('log')->name('activity.purge');
        Route::delete('activity', [Admin\ActivityController::class, 'clear'])->name('activity.clear');

        // IT Wing portal management
        Route::get('cadres/export', [Admin\CadreController::class, 'export'])->name('cadres.export');
        Route::put('cadres/{cadre}/status', [Admin\CadreController::class, 'status'])->name('cadres.status');
        Route::resource('cadres', Admin\CadreController::class)->except('show');
        Route::get('resources/{resource}/download', [Admin\ResourceController::class, 'download'])->name('resources.download');
        Route::get('resources/{resource}/track', [Admin\ResourceController::class, 'track'])->name('resources.track');
        Route::resource('resources', Admin\ResourceController::class)->except('show');
        Route::resource('knowledge', Admin\KnowledgeController::class)->except('show')->parameters(['knowledge' => 'article']);
        Route::resource('announcements', Admin\AnnouncementController::class)->except('show');
        Route::resource('boards', Admin\BoardController::class)->except('show');
        Route::resource('updates', Admin\UpdateController::class)->except('show')->parameters(['updates' => 'thread']);
        Route::get('forum', [Admin\ForumController::class, 'index'])->name('forum.index');
        Route::get('forum/{thread}', [Admin\ForumController::class, 'show'])->name('forum.show');
        Route::put('forum/{thread}', [Admin\ForumController::class, 'moderate'])->name('forum.moderate');
        Route::delete('forum/{thread}', [Admin\ForumController::class, 'destroy'])->name('forum.destroy');
        Route::put('forum/replies/{reply}', [Admin\ForumController::class, 'moderateReply'])->name('forum.moderateReply');
        Route::delete('forum/replies/{reply}', [Admin\ForumController::class, 'destroyReply'])->name('forum.destroyReply');
        Route::put('forum/flags/{flag}', [Admin\ForumController::class, 'resolve'])->name('forum.resolve');
        Route::resource('suggestions', Admin\SuggestionController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports');
    });
});
