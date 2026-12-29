<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

/**
 * Gatekeeper for the IT Wing portal (/portal):
 *  - guests are sent to the portal sign-in page;
 *  - cadres who are not verified yet (or were rejected / suspended) only see their status page.
 */
class EnsureCadre
{
    public function handle(Request $request, Closure $next)
    {
        $cadre = Auth::guard('cadre')->user();

        if (! $cadre) {
            return redirect()->guest(route('portal.login'));
        }

        View::share('cadre', $cadre);

        if (! $cadre->isVerified()) {
            return response()->view('portal.status', ['cadre' => $cadre], 403);
        }

        return $next($request);
    }
}
