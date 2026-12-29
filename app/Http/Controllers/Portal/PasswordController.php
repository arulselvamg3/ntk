<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use App\Support\Mailer;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/** "Forgot password" for cadres. Offered only while the password-reset email is switched on in the CMS. */
class PasswordController extends Controller
{
    private function guardOn(): void
    {
        abort_unless(Mailer::enabled('password_reset'), 404);
    }

    public function request()
    {
        $this->guardOn();

        return view('portal.auth.forgot');
    }

    public function email(Request $request)
    {
        $this->guardOn();
        $request->validate(['email' => 'required|email']);
        // Same answer whether or not the address is registered, so nobody can test which emails exist.
        Password::broker('cadres')->sendResetLink($request->only('email'));

        return back()->with('status', __('If that email belongs to a registered cadre, a reset link is on its way. Check your inbox and spam folder.'));
    }

    public function edit(Request $request, string $token)
    {
        $this->guardOn();

        return view('portal.auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $this->guardOn();
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::broker('cadres')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Cadre $cadre, string $password) {
                $cadre->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($cadre));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('portal.login')->with('status', __('Your password has been changed. Please sign in.'))
            : back()->withInput($request->only('email'))->withErrors(['email' => __('This reset link is not valid any more. Please ask for a new one.')]);
    }
}
