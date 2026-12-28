<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        // @icon('water') or @icon('water', 'i i-lg') renders an inline SVG line icon
        Blade::directive('icon', fn ($args) => "<?php echo \\App\\Support\\Icons::svg({$args}); ?>");

        // @allowed('schemes.edit') ... @endallowed — show a control only to users whose role permits it.
        Blade::if('allowed', fn (?string $permission) => (bool) auth()->user()?->canAccess($permission));

        // Share site settings + CMS menu pages with every public and admin view.
        View::composer(['layouts.*', 'site.*', 'admin.*', 'partials.*'], function ($view) {
            static $shared;
            if ($shared === null) {
                $ready = Schema::hasTable('settings');
                $shared = [
                    'site' => $ready ? Setting::all_cached() : [],
                    'menuPages' => $ready ? Page::where('is_published', true)->where('show_in_menu', true)->orderBy('menu_order')->get() : collect(),
                ];
            }
            $view->with($shared);
        });
    }
}
