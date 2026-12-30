<?php

namespace Tests\Feature;

use App\Models\Cadre;
use App\Models\ForumBoard;
use App\Models\ForumThread;
use App\Models\KbArticle;
use App\Models\Resource;
use App\Models\Role;
use App\Models\Suggestion;
use App\Models\User;
use Database\Seeders\PortalSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItWingPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, PortalSeeder::class]);
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Super', 'email' => 'super@test.local', 'password' => 'secret123', 'is_admin' => true, 'is_active' => true]);
    }

    private function staff(string $role): User
    {
        return User::create(['name' => $role, 'email' => str($role)->slug().'@test.local', 'password' => 'secret123',
            'is_active' => true, 'role_id' => Role::where('name', $role)->value('id')]);
    }

    private function cadre(array $attrs = []): Cadre
    {
        return Cadre::create($attrs + ['name' => 'Kayal Vizhi', 'phone' => '98765'.random_int(10000, 99999), 'district' => 'Madurai',
            'password' => 'password1', 'status' => 'verified', 'level' => 'member']);
    }

    public function test_registration_needs_an_email(): void
    {
        $this->from('/portal/register')->post('/portal/register', [
            'name' => 'Ilango', 'phone' => '9876543210', 'district' => 'Salem', 'password' => 'password1',
            'password_confirmation' => 'password1', 'pledge' => '1',
        ])->assertRedirect('/portal/register')->assertSessionHasErrors('email');
        $this->assertNull(Cadre::firstWhere('phone', '9876543210'));
    }

    public function test_registration_waits_for_verification_then_opens_the_portal(): void
    {
        $this->post('/portal/register', [
            'name' => 'Ilango', 'phone' => '+91 98765-43210', 'email' => 'ilango@test.local', 'district' => 'Salem', 'password' => 'password1',
            'password_confirmation' => 'password1', 'pledge' => '1', 'socials' => ['youtube' => 'https://youtube.com/@ilango', 'x' => ''],
        ])->assertRedirect(route('portal.dashboard'));

        $cadre = Cadre::firstWhere('phone', '9876543210');
        $this->assertNotNull($cadre, 'phone is stored without +91 and dashes');
        $this->assertSame('pending', $cadre->status);
        $this->assertSame(['youtube' => 'https://youtube.com/@ilango'], $cadre->socials);

        $this->get('/portal')->assertStatus(403)->assertSee('9876543210');
        $this->get('/portal/library')->assertStatus(403);

        // A CMS user with cadres.edit verifies them
        $this->actingAs($this->staff('IT Wing Coordinator'), 'web')
            ->put(route('admin.cadres.status', $cadre), ['status' => 'verified'])->assertRedirect();
        $cadre->refresh();
        $this->assertSame('verified', $cadre->status);
        $this->assertNotNull($cadre->verified_at);

        $this->actingAs($cadre, 'cadre')->get('/portal')->assertOk()->assertSee('Ilango');
    }

    public function test_sign_in_with_phone_or_email_and_wrong_password_fails(): void
    {
        $c = $this->cadre(['phone' => '9000000001', 'email' => 'k@test.local']);

        $this->post('/portal/login', ['login' => '+91 90000 00001', 'password' => 'nope'])->assertSessionHasErrors('login');
        $this->assertGuest('cadre');
        $this->post('/portal/login', ['login' => '090000 00001', 'password' => 'password1'])->assertRedirect(route('portal.dashboard'));
        $this->assertAuthenticatedAs($c, 'cadre');
        $this->post('/portal/logout');
        $this->post('/portal/login', ['login' => 'k@test.local', 'password' => 'password1'])->assertRedirect();
        $this->assertAuthenticatedAs($c, 'cadre');
    }

    public function test_cadres_cannot_open_the_cms_and_cms_users_are_not_cadres(): void
    {
        $this->actingAs($this->cadre(), 'cadre')->get('/admin')->assertRedirect(route('admin.login'));
        auth('cadre')->logout();
        $this->actingAs($this->admin(), 'web')->get('/portal')->assertRedirect(route('portal.login'));
    }

    public function test_library_respects_levels_and_counts_private_downloads(): void
    {
        Storage::fake('local');
        $member = $this->cadre();
        $path = UploadedFile::fake()->create('speech.mp4', 50, 'video/mp4')->store('resources', 'local');
        $open = Resource::create(['kind' => 'video', 'title' => 'Open clip', 'slug' => 'open-clip', 'file_path' => $path, 'file_name' => 'speech.mp4', 'min_level' => 'member']);
        $raw = Resource::create(['kind' => 'video', 'title' => 'Raw footage', 'slug' => 'raw-footage', 'external_url' => 'https://drive.google.com/x', 'min_level' => 'creator']);
        Resource::create(['kind' => 'image', 'title' => 'Draft art', 'slug' => 'draft-art', 'external_url' => 'https://x.test/a', 'is_published' => false]);

        $this->actingAs($member, 'cadre');
        $this->get('/portal/library')->assertOk()->assertSee('Open clip')->assertDontSee('Raw footage')->assertDontSee('Draft art');
        $this->get('/portal/library/raw-footage')->assertNotFound();
        $this->get('/portal/library/draft-art')->assertNotFound();
        $this->get('/portal/library/open-clip/download')->assertOk()->assertDownload('speech.mp4');
        $this->assertSame(1, $open->fresh()->download_count);
        $this->assertDatabaseHas('resource_downloads', ['resource_id' => $open->id, 'cadre_id' => $member->id]);

        // Files are not reachable without the portal
        $this->assertFileDoesNotExist(public_path('storage/'.$path));

        $member->update(['level' => 'creator']);
        $this->get('/portal/library')->assertSee('Raw footage');
        $this->get('/portal/library/raw-footage/download')->assertRedirect('https://drive.google.com/x');
    }

    public function test_forum_share_reply_flag_and_moderation(): void
    {
        $alice = $this->cadre(['name' => 'Alice']);
        $bob = $this->cadre(['name' => 'Bob']);
        $mod = $this->cadre(['name' => 'Mod', 'level' => 'moderator']);
        $share = ForumBoard::firstWhere('slug', 'share-your-work');

        // "Share your work" needs the published link
        $this->actingAs($alice, 'cadre')
            ->post('/portal/forum', ['board_id' => $share->id, 'title' => 'My first reel', 'body' => 'Water scheme explained'])
            ->assertSessionHasErrors('link_url');
        $this->post('/portal/forum', ['board_id' => $share->id, 'title' => 'My first reel', 'body' => 'Water scheme explained',
            'link_url' => 'https://www.instagram.com/reel/abc'])->assertRedirect();
        $t = ForumThread::firstWhere('title', 'My first reel');
        $this->assertSame(['Instagram', 'instagram'], $t->platform);

        // javascript: links are refused
        $this->post('/portal/forum', ['board_id' => $share->id, 'title' => 'Bad link', 'body' => 'xxxxx', 'link_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('link_url');

        $this->actingAs($bob, 'cadre')->post("/portal/forum/t/{$t->id}/reply", ['body' => 'Great work!'])->assertRedirect();
        $this->assertSame(1, $t->fresh()->reply_count);
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('portal.forum.like'), 'likes are gone: discussion only');
        $this->post("/portal/forum/flag/thread/{$t->id}", ['reason' => 'Wrong figure'])->assertRedirect();
        $this->assertDatabaseCount('forum_flags', 1);

        // Bob is not a moderator and cannot remove Alice's thread
        $this->post("/portal/forum/t/{$t->id}/moderate", ['action' => 'hide'])->assertForbidden();
        $this->delete("/portal/forum/thread/{$t->id}")->assertForbidden();

        $this->actingAs($mod, 'cadre')->post("/portal/forum/t/{$t->id}/moderate", ['action' => 'lock'])->assertRedirect();
        $this->actingAs($bob, 'cadre')->post("/portal/forum/t/{$t->id}/reply", ['body' => 'one more'])->assertSessionHasErrors('body');
        $this->actingAs($mod, 'cadre')->post("/portal/forum/t/{$t->id}/moderate", ['action' => 'hide']);
        $this->actingAs($bob, 'cadre')->get("/portal/forum/t/{$t->id}")->assertNotFound();
        $this->get('/portal/forum')->assertDontSee('My first reel');
        $this->actingAs($alice, 'cadre')->get("/portal/forum/t/{$t->id}")->assertOk(); // the author still sees it

        // Admin moderation: Forum Moderator role can close the flag but cannot manage cadres
        $staff = $this->staff('Forum Moderator');
        $this->actingAs($staff, 'web')->get('/admin/forum?view=flags')->assertOk()->assertSee('Wrong figure');
        $this->put(route('admin.forum.resolve', \App\Models\ForumFlag::first()))->assertRedirect();
        $this->assertNotNull(\App\Models\ForumFlag::first()->resolved_at);
        $this->get('/admin/cadres/create')->assertForbidden();
        $this->get('/admin/reports')->assertForbidden();
    }

    public function test_comments_are_threaded_and_removing_a_parent_keeps_the_conversation(): void
    {
        $this->withSession(['locale' => 'en']);
        $alice = $this->cadre(['name' => 'Alice']);
        $bob = $this->cadre(['name' => 'Bob']);
        $board = ForumBoard::firstWhere('slug', 'feedback');
        $t = ForumThread::create(['board_id' => $board->id, 'cadre_id' => $alice->id, 'title' => 'Poster check', 'body' => 'Please review', 'last_activity_at' => now()]);
        $other = ForumThread::create(['board_id' => $board->id, 'cadre_id' => $alice->id, 'title' => 'Other', 'body' => 'x', 'last_activity_at' => now()]);

        $this->actingAs($bob, 'cadre')->post("/portal/forum/t/{$t->id}/reply", ['body' => 'Top level comment'])->assertRedirect();
        $top = \App\Models\ForumReply::firstWhere('body', 'Top level comment');
        $this->actingAs($alice, 'cadre')->post("/portal/forum/t/{$t->id}/reply", ['body' => 'Answer to Bob', 'parent_id' => $top->id])->assertRedirect();
        $child = \App\Models\ForumReply::firstWhere('body', 'Answer to Bob');
        $this->assertSame($top->id, $child->parent_id);
        $this->post("/portal/forum/t/{$t->id}/reply", ['body' => 'Deeper reply', 'parent_id' => $child->id])->assertRedirect();
        $this->assertSame(3, $t->fresh()->reply_count);

        // A parent from another discussion is refused
        $this->post("/portal/forum/t/{$other->id}/reply", ['body' => 'Sneaky', 'parent_id' => $top->id])->assertSessionHasErrors('parent_id');

        $this->get("/portal/forum/t/{$t->id}?reply={$top->id}")->assertOk()
            ->assertSeeInOrder(['Top level comment', 'Answer to Bob', 'Deeper reply'])->assertSee('Replying to');

        // Bob removes his comment: it has replies, so it becomes a placeholder and the replies stay
        $this->actingAs($bob, 'cadre')->delete("/portal/forum/reply/{$top->id}")->assertRedirect();
        $this->assertNotNull($top->fresh()->removed_at);
        $this->get("/portal/forum/t/{$t->id}")->assertSee('This comment was removed by its author.')
            ->assertDontSee('Top level comment')->assertSee('Answer to Bob');
        $this->assertSame(2, $t->fresh()->reply_count);

        // A leaf comment is deleted outright
        $this->actingAs($alice, 'cadre')->delete('/portal/forum/reply/'.\App\Models\ForumReply::firstWhere('body', 'Deeper reply')->id);
        $this->assertDatabaseMissing('forum_replies', ['body' => 'Deeper reply']);
    }

    public function test_official_updates_are_posted_by_the_it_wing_and_discussed_by_cadres(): void
    {
        $this->withSession(['locale' => 'en']);
        $official = ForumBoard::firstWhere('slug', 'official-updates');
        $this->assertTrue($official->is_official);
        $c = $this->cadre(['level' => 'moderator']);

        // Not even moderators can post into the official board
        $this->actingAs($c, 'cadre')->post('/portal/forum', ['board_id' => $official->id, 'title' => 'Fake notice', 'body' => 'Some text'])->assertForbidden();
        $this->get('/portal/forum/new')->assertOk()->assertDontSee('value="'.$official->id.'"', false);

        $staff = $this->staff('IT Wing Coordinator');
        $this->actingAs($staff, 'web')->get('/admin/updates/create')->assertOk();
        $this->post('/admin/updates', ['board_id' => $official->id, 'title' => 'Share the rally clip today', 'body' => 'Post it with #NTK', 'is_pinned' => '1'])
            ->assertRedirect(route('admin.updates.index'));
        $u = ForumThread::firstWhere('title', 'Share the rally clip today');
        $this->assertSame($staff->id, $u->user_id);
        $this->assertNull($u->cadre_id);
        // Only official boards are accepted
        $this->post('/admin/updates', ['board_id' => ForumBoard::firstWhere('slug', 'feedback')->id, 'title' => 'x', 'body' => 'y'])->assertSessionHasErrors('board_id');

        $this->actingAs($c, 'cadre')->get('/portal/updates')->assertOk()->assertSee('Share the rally clip today')->assertSee('NTK IT Wing');
        $this->get('/portal/forum')->assertOk()->assertDontSee('<h3>Share the rally clip today', false);
        $this->get('/portal')->assertOk()->assertSee('Party news'); // in the tab bar
        $this->post("/portal/forum/t/{$u->id}/reply", ['body' => 'Done in Madurai!'])->assertRedirect();
        $this->assertSame(1, $u->fresh()->reply_count);
        $this->delete("/portal/forum/thread/{$u->id}")->assertForbidden();

        // A role without updates.* cannot manage them
        $this->actingAs($this->staff('Forum Moderator'), 'web')->get('/admin/updates')->assertForbidden();
    }

    public function test_video_calendar_groups_clips_by_their_day(): void
    {
        $this->withSession(['locale' => 'en']);
        $c = $this->cadre();
        Resource::create(['kind' => 'video', 'title' => 'Rally speech', 'slug' => 'rally', 'external_url' => 'https://x.test/1', 'clip_date' => '2026-11-05']);
        Resource::create(['kind' => 'video', 'title' => 'Press meet', 'slug' => 'press', 'external_url' => 'https://x.test/2', 'clip_date' => '2026-11-05']);
        Resource::create(['kind' => 'video', 'title' => 'Farmers meet', 'slug' => 'farmers', 'external_url' => 'https://x.test/3', 'clip_date' => '2026-11-20']);
        Resource::create(['kind' => 'image', 'title' => 'Poster art', 'slug' => 'poster', 'external_url' => 'https://x.test/4', 'clip_date' => '2026-11-05']);

        $this->actingAs($c, 'cadre');
        $this->get('/portal/library/calendar?month=2026-11&day=2026-11-05')->assertOk()
            ->assertSee('November 2026')->assertSee('Rally speech')->assertSee('Press meet')
            ->assertDontSee('Farmers meet')->assertSee('Poster art');
        $this->get('/portal/library/calendar?month=2026-11&day=2026-11-05&kind=video')->assertSee('Rally speech')->assertDontSee('Poster art');
        $this->get('/portal/library/calendar?month=2026-11&day=2026-11-20')->assertSee('Farmers meet')->assertDontSee('Rally speech');
        $this->get('/portal/library/calendar?month=garbage')->assertOk();
    }

    public function test_cadres_are_ranked_by_forum_posts(): void
    {
        $board = ForumBoard::firstWhere('slug', 'feedback');
        $quiet = $this->cadre(['name' => 'Quiet One']);
        $busy = $this->cadre(['name' => 'Busy Bee']);
        $t = ForumThread::create(['board_id' => $board->id, 'cadre_id' => $busy->id, 'title' => 'A', 'body' => 'b', 'last_activity_at' => now()]);
        \App\Models\ForumReply::create(['thread_id' => $t->id, 'cadre_id' => $busy->id, 'body' => 'more']);
        \App\Models\ForumReply::create(['thread_id' => $t->id, 'cadre_id' => $busy->id, 'body' => 'hidden one', 'is_hidden' => true]);

        $ranked = Cadre::withPostCount()->get();
        $this->assertSame('Busy Bee', $ranked->first()->name);
        $this->assertSame(2, (int) $ranked->first()->posts_count, 'hidden replies do not count');
        $this->actingAs($quiet, 'cadre')->get('/portal/cadres')->assertOk()->assertSeeInOrder(['Busy Bee', 'Quiet One']);
    }

    public function test_locked_board_is_for_moderators_only(): void
    {
        $board = ForumBoard::create(['name' => 'Notices', 'slug' => 'notices', 'is_locked' => true]);
        $this->actingAs($this->cadre(), 'cadre')
            ->post('/portal/forum', ['board_id' => $board->id, 'title' => 'Hello all', 'body' => 'Some text'])->assertForbidden();
        $this->actingAs($this->cadre(['level' => 'moderator']), 'cadre')
            ->post('/portal/forum', ['board_id' => $board->id, 'title' => 'Hello all', 'body' => 'Some text'])->assertRedirect();
    }

    public function test_suggestions_and_replies_reach_the_cadre(): void
    {
        $c = $this->cadre();
        $this->actingAs($c, 'cadre')->post('/portal/suggestions', ['topic' => 'content', 'subject' => 'More Tamil subtitles', 'message' => 'Please add subtitles to speeches.'])->assertRedirect();
        $s = Suggestion::first();

        $this->actingAs($this->staff('IT Wing Coordinator'), 'web')
            ->put(route('admin.suggestions.update', $s), ['status' => 'accepted', 'reply' => 'Good idea, we will add them.'])->assertRedirect();
        $this->assertNotNull($s->fresh()->replied_at);

        $this->actingAs($c, 'cadre')->get('/portal/suggestions')->assertOk()->assertSee('Good idea, we will add them.');
    }

    public function test_knowledge_base_public_and_cadre_only_articles(): void
    {
        KbArticle::create(['type' => 'factcheck', 'title' => 'Claim about dams', 'slug' => 'dams', 'claim' => 'No new dams were built',
            'verdict' => 'false', 'sources' => "Report | https://example.org/r\nnot a link | javascript:alert(1)", 'is_public' => true]);
        KbArticle::create(['type' => 'governance', 'title' => 'Internal brief', 'slug' => 'brief', 'is_public' => false]);

        $this->get('/knowledge')->assertOk()->assertSee('No new dams were built')->assertDontSee('Internal brief');
        $page = $this->get('/knowledge/dams')->assertOk()->assertSee('https://example.org/r');
        $this->assertStringNotContainsString('javascript:alert', $page->getContent());
        $this->get('/knowledge/brief')->assertRedirect(route('portal.login'));

        $this->actingAs($this->cadre(), 'cadre')->get('/knowledge/brief')->assertOk()->assertSee('Internal brief');
        $this->actingAs($this->cadre(['status' => 'pending']), 'cadre')->get('/knowledge/brief')->assertRedirect(route('portal.login'));
    }

    public function test_every_new_screen_renders(): void
    {
        $admin = $this->admin();
        $c = $this->cadre(['level' => 'moderator']);
        $r = Resource::create(['kind' => 'document', 'title' => 'Manifesto PDF', 'slug' => 'manifesto', 'external_url' => 'https://youtu.be/dQw4w9WgXcQ', 'sources' => 'Gov | https://tn.gov.in']);
        $a = KbArticle::create(['type' => 'solution', 'title' => 'Water', 'slug' => 'water', 'key_facts' => "One\nTwo"]);
        $t = ForumThread::create(['board_id' => ForumBoard::first()->id, 'cadre_id' => $c->id, 'resource_id' => $r->id, 'title' => 'Thread', 'body' => 'Body', 'link_url' => 'https://youtu.be/dQw4w9WgXcQ', 'last_activity_at' => now()]);
        $t->replies()->create(['cadre_id' => $c->id, 'body' => 'Reply']);
        $s = Suggestion::create(['cadre_id' => $c->id, 'subject' => 'S', 'message' => 'Message text']);
        $ann = \App\Models\Announcement::create(['title' => 'Notice', 'resource_id' => $r->id, 'is_pinned' => true]);
        $up = ForumThread::create(['board_id' => ForumBoard::firstWhere('slug', 'official-updates')->id, 'user_id' => $admin->id, 'title' => 'Daily task', 'body' => 'Do this', 'is_pinned' => true, 'last_activity_at' => now()]);
        $up->replies()->create(['cadre_id' => $c->id, 'body' => 'Done']);

        $this->actingAs($admin, 'web');
        foreach (['/admin', '/admin/cadres', '/admin/cadres/create', "/admin/cadres/{$c->id}/edit", '/admin/cadres/export', '/admin/resources',
            '/admin/resources/create?kind=image', '/admin/resources/manifesto/edit', '/admin/knowledge', '/admin/knowledge/create?type=factcheck',
            '/admin/knowledge/water/edit', '/admin/announcements', '/admin/announcements/create', "/admin/announcements/{$ann->id}/edit",
            '/admin/boards', '/admin/boards/create', '/admin/boards/share-your-work/edit', '/admin/forum', '/admin/forum?view=flags',
            '/admin/forum?view=hidden', "/admin/forum/{$t->id}", '/admin/suggestions', "/admin/suggestions/{$s->id}", '/admin/reports',
            '/admin/reports?days=365', '/admin/roles/create', '/admin/updates', '/admin/updates/create', "/admin/updates/{$up->id}/edit",
            "/admin/forum/{$up->id}", '/admin/activity'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($c, 'cadre');
        foreach (['/portal', '/portal/library', '/portal/library?kind=video&q=man', '/portal/library/manifesto', '/portal/forum', '/portal/forum?mine=1',
            '/portal/forum/b/share-your-work', '/portal/forum/new?board=feedback&resource='.$r->id, "/portal/forum/t/{$t->id}", '/portal/suggestions',
            '/portal/profile', '/portal/updates', "/portal/forum/t/{$up->id}", '/portal/library/calendar', '/portal/library/calendar?kind=all',
            '/portal/cadres', '/knowledge', '/knowledge?type=solution', '/knowledge/water', '/'] as $url) {
            $this->get($url)->assertOk();
        }

        auth('cadre')->logout();
        $this->get('/portal/login')->assertOk();
        $this->get('/portal/register')->assertOk();
    }

    public function test_fellow_cadres_list_shows_only_names_and_social_links(): void
    {
        $me = $this->cadre(['name' => 'Arul']);
        $this->cadre(['name' => 'Selvi', 'phone' => '9222222222', 'email' => 'selvi@test.local',
            'socials' => ['instagram' => 'https://instagram.com/selvi', 'x' => 'javascript:alert(1)']]);
        $this->cadre(['name' => 'Waiting Person', 'status' => 'pending']);

        $page = $this->actingAs($me, 'cadre')->get('/portal/cadres')->assertOk()
            ->assertSee('Selvi')->assertSee('https://instagram.com/selvi')
            ->assertDontSee('9222222222')->assertDontSee('selvi@test.local')->assertDontSee('Waiting Person');
        $this->assertStringNotContainsString('javascript:alert', $page->getContent());

        $this->get('/portal/cadres?social=1')->assertSee('Selvi')->assertDontSee('Arul</b> <small class="muted">', false); // no social links, so my own card is filtered out
        $this->get('/portal/cadres')->assertSee('Selvi')->assertSee('https://instagram.com/selvi');
    }

    public function test_profile_update_and_password_change(): void
    {
        $c = $this->cadre(['phone' => '9111111111']);
        $this->actingAs($c, 'cadre')->put('/portal/profile', ['name' => 'New Name', 'email' => 'new@test.local', 'district' => 'Erode', 'phone' => '9000000000'])->assertRedirect();
        $this->assertSame('New Name', $c->fresh()->name);
        $this->assertSame('9000000000', $c->fresh()->phone, 'cadres may add or change their own number');
        $this->put('/portal/profile', ['name' => 'New Name', 'email' => 'new@test.local', 'lives' => 'abroad', 'country' => 'Singapore', 'phone' => '+65 9123 4567'])->assertSessionHasNoErrors();
        $this->assertSame(['Singapore', '6591234567'], [$c->fresh()->country, $c->fresh()->phone]);
        $this->put('/portal/profile', ['name' => 'New Name', 'email' => 'new@test.local', 'lives' => 'tn', 'country' => 'Singapore', 'district' => 'Erode', 'phone' => ''])->assertSessionHasNoErrors();
        $this->assertSame([null, null, 'Erode'], [$c->fresh()->country, $c->fresh()->phone, $c->fresh()->district], 'back home: no country; number removed');

        $this->put('/portal/profile/password', ['current_password' => 'wrong', 'password' => 'newpass12', 'password_confirmation' => 'newpass12'])->assertSessionHasErrors('current_password');
        $this->put('/portal/profile/password', ['current_password' => 'password1', 'password' => 'newpass12', 'password_confirmation' => 'newpass12'])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpass12', $c->fresh()->password));
    }

    public function test_register_without_a_phone_and_from_abroad(): void
    {
        $base = ['name' => 'Malar', 'email' => 'malar@test.local', 'password' => 'password1', 'password_confirmation' => 'password1', 'pledge' => '1'];

        $this->post('/portal/register', $base + ['lives' => 'abroad'])->assertSessionHasErrors('country');
        $this->post('/portal/register', $base + ['lives' => 'tn'])->assertSessionHasErrors('district');
        $this->post('/portal/register', $base + ['lives' => 'abroad', 'country' => 'Atlantis'])->assertSessionHasErrors('country');

        $this->post('/portal/register', $base + ['lives' => 'abroad', 'country' => 'Malaysia'])->assertSessionHasNoErrors()->assertRedirect('/portal');
        $m = Cadre::where('email', 'malar@test.local')->sole();
        $this->assertSame(['Malaysia', null, null], [$m->country, $m->district, $m->phone]);
        $this->get('/portal')->assertSee('malar@test.local'); // pending page: "we will email you"
        auth('cadre')->logout();

        $this->post('/portal/register', ['name' => 'Kani', 'email' => 'kani@test.local', 'district' => 'Salem', 'password' => 'password1', 'password_confirmation' => 'password1', 'pledge' => '1'])
            ->assertSessionHasNoErrors();
        $this->assertNull(Cadre::where('email', 'kani@test.local')->value('phone'));
        $this->assertSame(2, Cadre::whereNull('phone')->count(), 'many cadres may have no number');
        auth('cadre')->logout();
        $this->get('/portal/register')->assertOk()->assertSee('value="abroad"', false)->assertSee('value="Malaysia"', false);
    }
}
