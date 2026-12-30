<?php

namespace Tests\Feature;

use App\Models\Cadre;
use App\Models\PushLog;
use App\Models\PushSubscription;
use App\Models\Resource;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Support\WebPush;
use Database\Seeders\PortalSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** The two installable apps and their push notifications. */
class PushNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, PortalSeeder::class]);
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        $this->withSession(['locale' => 'en']);
        $this->withoutDefer();
    }

    private function cadre(string $name, string $phone, string $district = 'Madurai'): Cadre
    {
        return Cadre::create(['name' => $name, 'phone' => $phone, 'email' => $phone.'@test.local', 'district' => $district,
            'password' => 'password1', 'status' => 'verified', 'level' => 'member']);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Super', 'email' => 'super@test.local', 'password' => 'secret123', 'is_admin' => true, 'is_active' => true]);
    }

    /** What a browser sends when it subscribes. */
    private function device(string $host = 'fcm.googleapis.com'): array
    {
        [, $raw] = WebPush::newKeyPair();

        return ['endpoint' => "https://$host/fcm/send/".bin2hex(random_bytes(8)), 'keys' => ['p256dh' => WebPush::b64($raw), 'auth' => WebPush::b64(random_bytes(16))]];
    }

    private function switchOn(): void
    {
        Setting::put(['push_enabled' => '1']);
    }

    public function test_each_app_has_its_own_manifest(): void
    {
        $p = $this->get('/app/portal.webmanifest')->assertOk()->assertHeader('Content-Type', 'application/manifest+json')->json();
        $this->assertSame('NTK IT Wing', $p['name']);
        $this->assertStringEndsWith('/portal', $p['scope']);
        $this->assertStringStartsWith($p['scope'], $p['start_url']);

        $a = $this->get('/app/admin.webmanifest')->assertOk()->json();
        $this->assertSame('NTK Admin', $a['name']);
        $this->assertStringEndsWith('/admin', $a['scope']);
        $this->assertStringStartsWith($a['scope'], $a['start_url']);
        $this->get('/app/other.webmanifest')->assertNotFound();

        foreach (['sw.js', 'offline.html', 'icons/portal-512.png', 'icons/admin-512.png', 'icons/portal-maskable-512.png', 'icons/badge-72.png'] as $f) {
            $this->assertFileExists(public_path($f));
        }
        $this->get('/portal/login')->assertOk()->assertSee('portal.webmanifest')->assertSee('sw.js?app=portal');
        $this->get('/admin/login')->assertOk()->assertSee('admin.webmanifest');
    }

    public function test_cadre_turns_notifications_on_and_off(): void
    {
        $kayal = $this->cadre('Kayal', '9000000001');
        $dev = $this->device();

        $this->actingAs($kayal, 'cadre')->postJson('/portal/push/subscribe', $dev)->assertStatus(409); // switched off by the IT Wing
        $this->get('/portal')->assertOk()->assertDontSee('data-push-toggle', false)->assertSee('data-pwa-install', false);

        $this->switchOn();
        $this->get('/portal')->assertOk()->assertSee('data-push-toggle', false);
        $this->postJson('/portal/push/subscribe', $dev)->assertOk();
        $this->postJson('/portal/push/subscribe', $dev)->assertOk(); // same phone twice = one row
        $this->assertSame(1, PushSubscription::where('owner_type', 'cadre')->where('owner_id', $kayal->id)->count());
        $this->postJson('/portal/push/subscribe', ['endpoint' => 'http://insecure.test/x', 'keys' => $dev['keys']])->assertStatus(422);

        $this->postJson('/portal/push/unsubscribe', ['endpoint' => $dev['endpoint']])->assertOk();
        $this->assertSame(0, PushSubscription::count());
    }

    public function test_new_video_today_is_pushed_and_dead_devices_are_dropped(): void
    {
        $this->switchOn();
        $kayal = $this->cadre('Kayal', '9000000001');
        $selvi = $this->cadre('Selvi', '9000000002');
        $live = $this->device();
        $gone = $this->device('updates.push.services.mozilla.com');
        $this->actingAs($kayal, 'cadre')->postJson('/portal/push/subscribe', $live);
        $this->actingAs($selvi, 'cadre')->postJson('/portal/push/subscribe', $gone);

        Http::fake(['fcm.googleapis.com/*' => Http::response('', 201), 'updates.push.services.mozilla.com/*' => Http::response('', 410)]);
        $this->actingAs($this->admin(), 'web')->post('/admin/resources', [
            'kind' => 'video', 'title' => 'CM speech', 'title_ta' => 'முதல்வர் பேச்சு', 'external_url' => 'https://youtu.be/abcdefghijk',
            'clip_date' => today()->toDateString(), 'min_level' => 'member', 'is_published' => '1',
        ])->assertRedirect();

        Http::assertSentCount(2);
        Http::assertSent(fn (HttpRequest $r) => str_contains($r->url(), 'fcm.googleapis.com')
            && $r->hasHeader('Content-Encoding', 'aes128gcm') && str_starts_with($r->header('Authorization')[0], 'vapid t=')
            && strlen($r->body()) > 86);
        $this->assertSame(1, PushSubscription::count(), 'the 410 device is removed');
        $log = PushLog::sole();
        $this->assertSame(['new_video', 1, 1], [$log->type, $log->sent, $log->failed]);
        $this->assertSame('முதல்வர் பேச்சு', $log->body);

        // An old date or switched off: nothing is sent
        Http::fake();
        $this->post('/admin/resources', ['kind' => 'video', 'title' => 'Old clip', 'external_url' => 'https://youtu.be/bcdefghijkl',
            'clip_date' => today()->subDays(3)->toDateString(), 'min_level' => 'member', 'is_published' => '1']);
        Setting::put(['push_t_new_video' => '0']);
        $this->post('/admin/resources', ['kind' => 'video', 'title' => 'Muted', 'external_url' => 'https://youtu.be/cdefghijklm',
            'clip_date' => today()->toDateString(), 'min_level' => 'member', 'is_published' => '1']);
        Http::assertNothingSent();
    }

    public function test_replies_and_staff_alerts_reach_the_right_people(): void
    {
        $this->switchOn();
        Http::fake(['*' => Http::response('', 201)]);
        $kayal = $this->cadre('Kayal', '9000000001');
        $selvi = $this->cadre('Selvi', '9000000002');
        $this->actingAs($kayal, 'cadre')->postJson('/portal/push/subscribe', $this->device());
        $this->actingAs($selvi, 'cadre')->postJson('/portal/push/subscribe', $this->device());

        $board = \App\Models\ForumBoard::where('is_official', false)->first();
        $thread = \App\Models\ForumThread::create(['board_id' => $board->id, 'cadre_id' => $kayal->id, 'title' => 'Water plan', 'body' => 'Ideas?', 'last_activity_at' => now()]);
        $this->actingAs($selvi, 'cadre')->post("/portal/forum/t/{$thread->id}/reply", ['body' => 'Good idea']);
        $this->assertSame([1, 'reply'], [PushLog::latest('id')->value('sent'), PushLog::latest('id')->value('type')]); // Kayal only, not Selvi herself

        // A staff member whose role can see cadres gets "new cadre"; one who cannot, does not.
        $viewer = User::create(['name' => 'Viewer', 'email' => 'v@test.local', 'password' => 'secret123', 'is_active' => true,
            'role_id' => Role::create(['name' => 'Cadre desk', 'permissions' => ['cadres.view']])->id]);
        $other = User::create(['name' => 'Other', 'email' => 'o@test.local', 'password' => 'secret123', 'is_active' => true,
            'role_id' => Role::create(['name' => 'Gallery', 'permissions' => ['gallery.view']])->id]);
        $this->actingAs($viewer, 'web')->postJson('/admin/push/subscribe', $this->device())->assertOk(); // open to every CMS user
        $this->actingAs($other, 'web')->postJson('/admin/push/subscribe', $this->device())->assertOk();
        auth('cadre')->logout();
        auth('web')->logout();

        $this->post('/portal/register', ['name' => 'New One', 'phone' => '9000000009', 'email' => 'new@test.local', 'district' => 'Salem',
            'password' => 'password1', 'password_confirmation' => 'password1', 'pledge' => '1'])->assertSessionHasNoErrors();
        $log = PushLog::where('type', 'staff_new_cadre')->sole();
        $this->assertSame(1, $log->sent);
    }

    public function test_admin_page_saves_switches_and_sends_to_a_district(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'web')->get('/admin/push')->assertOk()->assertSee('Notifications are OFF')->assertSee('New video for the day');
        $this->assertNotEmpty(Setting::get('push_vapid_public'));

        $this->put('/admin/push', ['push_enabled' => '1', 't_new_video' => '1'])->assertRedirect();
        $this->assertSame('1', Setting::get('push_enabled'));
        $this->assertSame('0', Setting::get('push_t_reply'));

        Http::fake(['*' => Http::response('', 201)]);
        $m = $this->cadre('Kayal', '9000000001', 'Madurai');
        $s = $this->cadre('Selvi', '9000000002', 'Salem');
        foreach ([$m, $s] as $c) {
            \App\Support\Push::subscribe('cadre', $c->id, $this->device(), 'test');
        }
        $this->post('/admin/push/send', ['title' => 'Meeting', 'body' => 'Tonight 6 pm', 'district' => 'Madurai'])->assertSessionHas('success', 'Sent to 1 device(s).');
        $this->assertSame('Cadres · Madurai', PushLog::sole()->audience);
        $this->get('/admin/push')->assertSee('Meeting')->assertSee('by Super');

        $this->post('/admin/push/test')->assertSessionHasErrors('push'); // this admin has no device yet
    }
}
