<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Tamil first. Visitors can switch to English; the choice is remembered in the session. */
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin', 'admin/*')) {
            app()->setLocale('en');

            return $next($request);
        }
        $locale = $request->session()->get('locale', 'ta');
        app()->setLocale(in_array($locale, ['ta', 'en']) ? $locale : 'ta');
        \Carbon\Carbon::setLocale(app()->getLocale()); // dates and "2 hours ago" in the visitor's language

        return $next($request);
    }
}
