<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('portal.auth.register');
    }

    public function register(Request $request)
    {
        $request->merge(['phone' => self::normalisePhone($request->input('phone'))]);

        $d = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|digits_between:10,15|unique:cadres,phone',
            'email' => 'required|email|max:190|unique:cadres,email',
            'district' => ['required', Rule::in(Portal::districts())],
            'constituency' => 'nullable|string|max:120',
            'member_id' => 'nullable|string|max:60',
            'about' => 'nullable|string|max:500',
            'socials' => 'nullable|array',
            'socials.*' => 'nullable|url:http,https|max:255',
            'password' => 'required|string|min:8|confirmed',
            'pledge' => 'accepted',
        ], [
            'phone.unique' => __('This mobile number is already registered. Please sign in.'),
            'email.required' => __('Please enter your email. You can sign in with it and reset your password if you forget it.'),
            'email.unique' => __('This email is already registered. Please sign in.'),
            'pledge.accepted' => __('Please accept the pledge to continue.'),
        ]);

        unset($d['pledge']);
        $d['socials'] = array_filter($d['socials'] ?? []);
        $d['status'] = 'pending';
        $d['level'] = 'member';

        $cadre = Cadre::create($d);
        \App\Support\Notify::cadreRegistered($cadre);
        \App\Support\Notify::adminNewCadre($cadre);
        Auth::guard('cadre')->login($cadre);
        $request->session()->regenerate();

        return redirect()->route('portal.dashboard');
    }

    public function showLogin()
    {
        return view('portal.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate(['login' => 'required|string|max:190', 'password' => 'required|string']);

        $login = trim($request->input('login'));
        $field = str_contains($login, '@') ? 'email' : 'phone';
        $value = $field === 'phone' ? self::normalisePhone($login) : $login;

        if (! Auth::guard('cadre')->attempt([$field => $value, 'password' => $request->input('password')], $request->boolean('remember'))) {
            return back()->withInput($request->only('login'))->withErrors(['login' => __('Mobile number / email or password is wrong.')]);
        }

        $request->session()->regenerate();
        Auth::guard('cadre')->user()->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('portal.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('cadre')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login');
    }

    /** "+91 98765-43210" → "9876543210" (Indian numbers lose the country code). */
    public static function normalisePhone(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }
}
