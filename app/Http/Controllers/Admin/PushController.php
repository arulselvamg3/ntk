<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cadre;
use App\Models\PushLog;
use App\Models\PushSubscription;
use App\Models\Setting;
use App\Support\Portal;
use App\Support\Push;
use App\Support\WebPush;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin > Push notifications: master switch, which alerts go out, a message to cadres, a test, and the send log. */
class PushController extends AdminController
{
    public function index(Request $request)
    {
        WebPush::vapid(); // make the keys on first visit

        return view('admin.push.index', [
            's' => Setting::all_cached(),
            'on' => Push::on(),
            'counts' => Push::counts(),
            'mine' => PushSubscription::where('owner_type', 'user')->where('owner_id', auth()->id())->count(),
            'logs' => PushLog::query()
                ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('title', 'like', '%'.$request->q.'%')->orWhere('body', 'like', '%'.$request->q.'%')))
                ->latest('id')->paginate(20)->withQueryString(),
            'districts' => Cadre::where('status', 'verified')->whereNotNull('district')->distinct()->orderBy('district')->pluck('district'),
        ]);
    }

    public function update(Request $request)
    {
        $d = ['push_enabled' => $request->boolean('push_enabled') ? '1' : '0'];
        foreach (array_keys(Push::TYPES) as $type) {
            $d['push_t_'.$type] = $request->boolean('t_'.$type) ? '1' : '0';
        }
        Setting::put($d);

        return back()->with('success', $d['push_enabled'] === '1' ? 'Saved. Notifications are ON.' : 'Saved. Notifications are OFF, so nothing will be sent.');
    }

    /** A message from the IT Wing to all cadres, one district, or one level. */
    public function send(Request $request)
    {
        $d = $request->validate([
            'title' => 'required|string|max:80',
            'body' => 'required|string|max:200',
            'link' => 'nullable|url:http,https|max:300',
            'district' => 'nullable|string|max:100',
            'level' => ['nullable', Rule::in(array_keys(Portal::LEVELS))],
        ]);
        if (! Push::on()) {
            return back()->withInput()->withErrors(['title' => 'Switch notifications on and save first.']);
        }
        $q = Cadre::where('status', 'verified')
            ->when($d['district'] ?? null, fn ($q, $v) => $q->where('district', $v))
            ->when($d['level'] ?? null, fn ($q, $v) => $q->where('level', $v));
        $audience = trim('Cadres'.(($d['district'] ?? null) ? ' · '.$d['district'] : '').(($d['level'] ?? null) ? ' · '.Portal::LEVELS[$d['level']] : ''));

        [$sent, $failed] = Push::toCadres('broadcast', $d['title'], $d['body'], ($d['link'] ?? null) ?: route('portal.dashboard'), $q, $audience, auth()->user()->name, true);

        return back()->with('success', $sent + $failed === 0
            ? 'Nobody in that group has notifications on yet.'
            : "Sent to $sent device(s)".($failed ? ", $failed failed" : '').'.');
    }

    /** Send a test to every device the signed-in user turned on. */
    public function test()
    {
        if (! Push::on()) {
            return back()->withErrors(['push' => 'Switch notifications on and save first.']);
        }
        [$sent, $failed] = Push::toStaff('test', 'Test from NTK Admin', 'Notifications are working on this device.', route('admin.push.index'), [auth()->id()], true);

        return $sent + $failed === 0
            ? back()->withErrors(['push' => 'This browser has no notifications on yet. Press "Turn on notifications" in the menu first.'])
            : ($sent ? back()->with('success', "Test sent to $sent device(s). It should appear in a few seconds.")
                : back()->withErrors(['push' => 'Sending failed. The server may not be able to reach the push service.']));
    }

    /** Every CMS user may turn notifications on for their own device (open route). */
    public function subscribe(Request $request)
    {
        abort_unless(Push::on(), 409, 'Notifications are switched off.');
        $d = $request->validate(Push::subscribeRules());
        Push::subscribe('user', auth()->id(), $d, $request->userAgent());

        return response()->json(['ok' => true]);
    }

    public function unsubscribe(Request $request)
    {
        PushSubscription::where('owner_type', 'user')->where('owner_id', auth()->id())
            ->where('endpoint_hash', PushSubscription::hashOf((string) $request->input('endpoint')))->delete();

        return response()->json(['ok' => true]);
    }
}
