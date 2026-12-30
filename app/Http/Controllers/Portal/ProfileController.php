<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('portal.profile', ['me' => auth('cadre')->user()]);
    }

    /** Phone number is the cadre's identity, so only the IT Wing can change it. */
    public function update(Request $request)
    {
        $me = auth('cadre')->user();
        $d = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:190', Rule::unique('cadres', 'email')->ignore($me->id)],
            'district' => ['required', Rule::in(Portal::districts())],
            'constituency' => 'nullable|string|max:120',
            'about' => 'nullable|string|max:500',
            'socials' => 'nullable|array',
            'socials.*' => 'nullable|url:http,https|max:255',
        ]);
        $d['socials'] = array_filter($d['socials'] ?? []);
        $me->update($d);

        return back()->with('success', __('Profile saved.'));
    }

    public function password(Request $request)
    {
        $me = auth('cadre')->user();
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);
        if (! Hash::check($request->input('current_password'), $me->password)) {
            return back()->withErrors(['current_password' => __('Your current password is wrong.')]);
        }
        $me->update(['password' => $request->input('password')]);

        return back()->with('success', __('Password changed.'));
    }
}
