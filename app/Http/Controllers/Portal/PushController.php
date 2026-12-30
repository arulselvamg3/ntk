<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\PushSubscription;
use App\Support\Push;
use Illuminate\Http\Request;

/** A cadre turns notifications on or off for this phone or computer. */
class PushController extends Controller
{
    public function subscribe(Request $request)
    {
        abort_unless(Push::on(), 409, 'Notifications are switched off.');
        $d = $request->validate(Push::subscribeRules());
        Push::subscribe('cadre', auth('cadre')->id(), $d, $request->userAgent());

        return response()->json(['ok' => true]);
    }

    public function unsubscribe(Request $request)
    {
        $endpoint = (string) $request->input('endpoint');
        PushSubscription::where('owner_type', 'cadre')->where('owner_id', auth('cadre')->id())
            ->where('endpoint_hash', PushSubscription::hashOf($endpoint))->delete();

        return response()->json(['ok' => true]);
    }
}
