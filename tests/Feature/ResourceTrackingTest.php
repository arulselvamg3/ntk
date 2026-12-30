<?php

namespace Tests\Feature;

use App\Models\Cadre;
use App\Models\ForumThread;
use App\Models\Resource;
use App\Models\ResourceAction;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PortalSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Daily video task: open, share, post your reel; counts per video; the Feed; the admin Track page. */
class ResourceTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, PortalSeeder::class]);
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        $this->withSession(['locale' => 'en']);
    }

    private function cadre(string $name, string $phone, string $level = 'member'): Cadre
    {
        return Cadre::create(['name' => $name, 'phone' => $phone, 'email' => $phone.'@test.local', 'district' => 'Madurai',
            'password' => 'password1', 'status' => 'verified', 'level' => $level]);
    }

    private function video(array $attrs = []): Resource
    {
        return Resource::create($attrs + ['kind' => 'video', 'title' => 'CM speech on water', 'slug' => 'cm-water',
            'external_url' => 'https://youtu.be/abcdefghijk', 'clip_date' => today()->toDateString(), 'min_level' => 'member']);
    }

    public function test_open_share_and_post_are_counted_once_per_cadre(): void
    {
        $v = $this->video();
        $kayal = $this->cadre('Kayal', '9000000001');
        $this->cadre('Selvi', '9000000002');

        $this->actingAs($kayal, 'cadre');
        $this->get('/portal/library/cm-water/go')->assertRedirect('https://youtu.be/abcdefghijk');
        $this->get('/portal/library/cm-water/go'); // again: still one cadre
        $this->get('/portal/library/cm-water/share/whatsapp')->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/?text=', $this->get('/portal/library/cm-water/share/whatsapp')->headers->get('Location'));
        $this->postJson('/portal/library/cm-water/shared', ['platform' => 'copy'])->assertOk();
        $this->get('/portal/library/cm-water/share/instagram')->assertNotFound();

        $this->post('/portal/library/cm-water/post', ['link_url' => 'https://www.instagram.com/reel/xyz', 'caption' => 'My take on water rights'])
            ->assertRedirect('/portal/library/cm-water');
        $this->post('/portal/library/cm-water/post', ['link_url' => ''])->assertSessionHasErrors('link_url');

        $this->assertSame(1, ResourceAction::where('action', 'open')->count());
        $this->assertSame(['copy', 'whatsapp'], ResourceAction::where('action', 'share')->orderBy('platform')->pluck('platform')->all());
        $reel = ForumThread::firstWhere('resource_id', $v->id);
        $this->assertSame('https://www.instagram.com/reel/xyz', $reel->link_url);
        $this->assertSame($kayal->id, $reel->cadre_id);

        $stats = Resource::withStats()->find($v->id);
        $this->assertSame(1, $stats->cadres_count, 'one cadre took part, however many things they did');
        $this->assertSame(1, $stats->posts_count);

        $this->get('/portal/library/cm-water')->assertOk()->assertSee('Your 3 steps')->assertSee('Instagram')
            ->assertSeeInOrder(['<b>1</b> / 2', 'cadres took part'], false);
        $this->get('/portal/feed')->assertOk()->assertSee('My take on water rights')->assertSee('CM speech on water');
        $this->get('/portal/feed?show=mine')->assertSee('My take on water rights');
        $this->get('/portal')->assertOk()->assertSee("Today's videos")->assertSee('CM speech on water')->assertSee('Done');
    }

    public function test_download_original_opens_the_drive_link_and_counts(): void
    {
        $v = $this->video(['download_url' => 'https://drive.google.com/file/d/abc/view']);
        $this->actingAs($this->cadre('Kayal', '9000000001'), 'cadre');
        $this->get('/portal/library/cm-water')->assertSee('Download original')->assertSee('Open the video');
        $this->get('/portal/library/cm-water/original')->assertRedirect('https://drive.google.com/file/d/abc/view');
        $this->assertSame(1, $v->fresh()->download_count);
        $this->assertTrue(ResourceAction::where('action', 'open')->exists());

        $this->video(['slug' => 'no-drive', 'title' => 'No drive']);
        $this->get('/portal/library/no-drive')->assertDontSee('Download original');
        $this->get('/portal/library/no-drive/original')->assertNotFound();
    }

    public function test_cadres_cannot_act_on_items_above_their_level(): void
    {
        $this->video(['slug' => 'raw', 'min_level' => 'creator']);
        $this->actingAs($this->cadre('Kayal', '9000000001'), 'cadre');
        $this->get('/portal/library/raw/go')->assertNotFound();
        $this->get('/portal/library/raw/original')->assertNotFound();
        $this->get('/portal/library/raw/share/whatsapp')->assertNotFound();
        $this->post('/portal/library/raw/post', ['link_url' => 'https://x.test/r'])->assertNotFound();
        $this->assertSame(0, ResourceAction::count());
    }

    public function test_admin_track_page_shows_who_posted_and_who_has_not(): void
    {
        $v = $this->video();
        $kayal = $this->cadre('Kayal', '9000000001');
        $this->cadre('Selvi', '9000000002');
        $this->actingAs($kayal, 'cadre')->post('/portal/library/cm-water/post', ['link_url' => 'https://youtube.com/shorts/abc']);

        $admin = User::create(['name' => 'Super', 'email' => 'super@test.local', 'password' => 'secret123', 'is_admin' => true, 'is_active' => true]);
        $this->actingAs($admin, 'web')->get('/admin/resources')->assertOk()->assertSee('1</b>/2 cadres took part', false)->assertSee('Track');
        $this->get('/admin/resources/cm-water/track')->assertOk()->assertSee('Kayal')->assertSee('Selvi')->assertSee('posted their reel');
        $this->get('/admin/resources/cm-water/track?show=todo')->assertOk()->assertSee('Selvi')->assertDontSee('Kayal');
        $this->get('/admin/resources/cm-water/track?show=done')->assertOk()->assertSee('Kayal')->assertDontSee('Selvi');

        $role = Role::create(['name' => 'No Library', 'permissions' => ['dashboard.view']]);
        $staff = User::create(['name' => 'N', 'email' => 'n@test.local', 'password' => 'secret123', 'is_active' => true, 'role_id' => $role->id]);
        $this->actingAs($staff, 'web')->get('/admin/resources/cm-water/track')->assertForbidden();
    }
}
