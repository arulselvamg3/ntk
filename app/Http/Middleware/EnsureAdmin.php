<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use App\Support\Access;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Gatekeeper for every /admin route:
 *  1. the user must be signed in, active, and either a super admin or have a role;
 *  2. the user's role must allow the permission the route needs (see App\Support\Access::forRoute);
 *  3. every successful change (POST/PUT/DELETE) is written to the activity log.
 */
class EnsureAdmin
{
    private const VERBS = ['store' => 'create', 'update' => 'update', 'destroy' => 'delete'];

    public function handle(Request $request, Closure $next)
    {
        // Always the CMS guard: a signed-in portal cadre is never treated as a CMS user.
        $user = Auth::guard('web')->user();

        if (! $user) {
            return redirect()->guest(route('admin.login'));
        }

        if (! $user->canEnterAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors(['email' => 'Your account does not have CMS access. Please contact a super admin.']);
        }

        $routeName = $request->route()?->getName();
        $permission = Access::forRoute($routeName);

        if (! $user->canAccess($permission)) {
            ActivityLog::record('denied', explode('.', (string) $routeName)[1] ?? null, $routeName);

            return response()->view('admin.denied', ['permission' => $permission], 403);
        }

        $response = $next($request);

        $parts = explode('.', (string) $routeName);
        // Deleting from the activity log is not itself logged here: clearing records its own single line.
        if (! $request->isMethodSafe() && $response->getStatusCode() < 400 && ! $request->session()->has('errors') && ($parts[1] ?? '') !== 'activity') {
            $verb = self::VERBS[$parts[2] ?? ''] ?? 'update';
            ActivityLog::record($verb, $parts[1] ?? null, $this->subject($request));
        }

        return $response;
    }

    /** A readable label for the record the request touched. */
    private function subject(Request $request): ?string
    {
        foreach ($request->route()?->parameters() ?? [] as $param) {
            if ($param instanceof Model) {
                $label = $param->title ?? $param->name ?? $param->email ?? null;

                return '#'.$param->getKey().($label ? ' '.$label : '');
            }
            if (is_scalar($param)) {
                return (string) $param;
            }
        }

        return $request->input('title') ?? $request->input('name');
    }
}
