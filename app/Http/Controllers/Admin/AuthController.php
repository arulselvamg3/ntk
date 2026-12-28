<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return Auth::check() && Auth::user()->canEnterAdmin() ? redirect()->route('admin.dashboard') : view('admin.login');
    }

    public function login(Request $request)
    {
        $creds = $request->validate(['email' => 'required|email', 'password' => 'required']);

        $this->upgradeForeignBcrypt($creds['email'], $creds['password']);

        try {
            $ok = Auth::attempt($creds, $request->boolean('remember'));
        } catch (\RuntimeException $e) {
            // The stored password is not a hash Laravel can check (e.g. typed into the database as plain text).
            report($e);
            $ok = false;
        }

        if ($ok) {
            $user = Auth::user();

            if (! $user->canEnterAdmin()) {
                ActivityLog::record('login blocked', null, $user->is_active ? 'no role' : 'account disabled', $user);
                Auth::logout();

                return back()->withErrors(['email' => $user->is_active
                    ? 'Your account has no CMS role yet. Please ask a super admin to assign one.'
                    : 'Your account has been disabled. Please contact a super admin.'])->onlyInput('email');
            }

            $request->session()->regenerate();
            $user->forceFill(['last_login_at' => now()])->save();
            ActivityLog::record('login', null, null, $user);

            return redirect()->intended(route('admin.dashboard'));
        }

        ActivityLog::record('login failed', null, $request->input('email'));

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    /**
     * Hashes made by online "bcrypt generators" or other languages start with $2a$ / $2b$.
     * PHP can verify them, but Laravel's bcrypt hasher refuses them. If the password matches,
     * store a fresh Laravel ($2y$) hash so the normal sign-in works from now on.
     */
    private function upgradeForeignBcrypt(string $email, string $password): void
    {
        $user = User::where('email', $email)->first();

        if ($user && preg_match('/^\$2[ab]\$/', (string) $user->password) && password_verify($password, $user->password)) {
            $user->forceFill(['password' => Hash::make($password)])->save();
        }
    }

    public function logout(Request $request)
    {
        ActivityLog::record('logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function editPassword()
    {
        return view('admin.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);
        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password updated.');
    }
}
