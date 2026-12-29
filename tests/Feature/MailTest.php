<?php

namespace Tests\Feature;

use App\Mail\Notice;
use App\Models\Cadre;
use App\Models\MailLog;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Suggestion;
use App\Models\User;
use Database\Seeders\PortalSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, PortalSeeder::class]);
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
    }

    private function super(): User
    {
        return User::firstOrCreate(['email' => 'super@test.local'], ['name' => 'Super', 'password' => 'secret123', 'is_admin' => true, 'is_active' => true]);
    }

    private function switchOn(array $extra = []): void
    {
        $this->actingAs($this->super(), 'web')->put(route('admin.mail.update'), $extra + [
            'mail_enabled' => '1', 'mail_host' => 'smtp.example.test', 'mail_port' => 587, 'mail_encryption' => 'tls',
            'mail_username' => 'bot', 'mail_password' => 'top-secret', 'mail_from_address' => 'no-reply@example.test',
            'mail_from_name' => 'NTK', 'mail_admin_to' => 'office@example.test',
            't_cadre_registered' => '1', 't_cadre_status' => '1', 't_suggestion_reply' => '1', 't_password_reset' => '1',
            't_admin_new_cadre' => '1', 't_admin_new_message' => '1', 't_admin_new_suggestion' => '1',
        ])->assertRedirect();
        auth('web')->logout();
    }

    private function register(string $phone = '9876500001', string $email = 'kayal@example.test'): void
    {
        $this->post('/portal/register', ['name' => 'Kayal', 'phone' => $phone, 'email' => $email, 'district' => 'Salem',
            'password' => 'password1', 'password_confirmation' => 'password1', 'pledge' => '1'])->assertRedirect();
        auth('cadre')->logout();
    }

    public function test_nothing_is_sent_while_email_is_off(): void
    {
        Mail::fake();
        $this->register();
        $this->post(route('messages.store'), ['type' => 'contact', 'name' => 'Visitor', 'message' => 'Hello there'])->assertRedirect();
        Mail::assertNothingSent();
        $this->assertSame(0, MailLog::count());
        $this->get('/portal/forgot-password')->assertNotFound();
        $this->get('/portal/login')->assertDontSee('forgot-password');
    }

    public function test_settings_are_saved_with_an_encrypted_password_and_emails_go_out(): void
    {
        Mail::fake();
        $this->switchOn();
        $this->assertSame('1', Setting::get('mail_enabled'));
        $this->assertNotSame('top-secret', Setting::get('mail_password'));
        $this->assertSame('top-secret', \App\Support\Mailer::password());

        // Saving again without typing a password keeps it
        $this->actingAs($this->super(), 'web')->put(route('admin.mail.update'), ['mail_enabled' => '1', 'mail_host' => 'smtp.example.test',
            'mail_encryption' => 'tls', 'mail_from_address' => 'no-reply@example.test', 't_cadre_registered' => '1', 't_admin_new_cadre' => '1',
            't_cadre_status' => '1', 't_admin_new_message' => '1', 't_suggestion_reply' => '1', 't_admin_new_suggestion' => '1', 't_password_reset' => '1',
            'mail_admin_to' => 'office@example.test']);
        $this->assertSame('top-secret', \App\Support\Mailer::password());
        $this->get(route('admin.mail.index'))->assertOk()->assertSee('Email is ON')->assertDontSee('top-secret');
        auth('web')->logout();

        $this->register();
        Mail::assertSent(Notice::class, fn ($m) => $m->hasTo('kayal@example.test'));
        Mail::assertSent(Notice::class, fn ($m) => $m->hasTo('office@example.test') && str_contains($m->subject, 'Kayal'));
        $this->assertSame(2, MailLog::where('status', 'sent')->count());

        // Staff verify the cadre: the cadre is told (in Tamil)
        $cadre = Cadre::firstWhere('phone', '9876500001');
        $this->actingAs($this->super(), 'web')->put(route('admin.cadres.status', $cadre), ['status' => 'verified'])->assertRedirect();
        Mail::assertSent(Notice::class, fn ($m) => $m->hasTo('kayal@example.test') && $m->heading === __('Welcome to the IT Wing portal, :name', ['name' => 'Kayal'], 'ta'));

        // Contact message and suggestion alerts, then a reply back to the cadre
        $this->post(route('messages.store'), ['type' => 'contact', 'name' => 'Visitor', 'message' => 'Hello there']);
        Mail::assertSent(Notice::class, fn ($m) => str_contains($m->subject, 'Visitor'));
        $this->actingAs($cadre->fresh(), 'cadre')->post('/portal/suggestions', ['topic' => 'content', 'subject' => 'More subtitles', 'message' => 'Please add subtitles.']);
        Mail::assertSent(Notice::class, fn ($m) => $m->subject === 'New suggestion: More subtitles');
        $s = Suggestion::first();
        $this->actingAs($this->super(), 'web')->put(route('admin.suggestions.update', $s), ['status' => 'accepted', 'reply' => 'Done, thanks!']);
        Mail::assertSent(Notice::class, fn ($m) => $m->hasTo('kayal@example.test') && in_array('Done, thanks!', $m->lines, true));
    }

    public function test_a_switched_off_email_is_not_sent(): void
    {
        Mail::fake();
        $this->switchOn(['t_admin_new_cadre' => '0']);
        $this->assertSame('0', Setting::get('mail_t_admin_new_cadre'));
        $this->register();
        Mail::assertSent(Notice::class, 1);
        Mail::assertNotSent(Notice::class, fn ($m) => $m->hasTo('office@example.test'));
    }

    public function test_a_failing_smtp_server_is_logged_and_does_not_break_the_page(): void
    {
        $this->switchOn(['mail_host' => '127.0.0.1', 'mail_port' => 9]);
        $this->register();
        $this->assertNotNull(Cadre::firstWhere('phone', '9876500001'), 'registration still worked');
        $this->assertGreaterThan(0, MailLog::where('status', 'failed')->count());
        $this->assertNotEmpty(MailLog::first()->error);
        $this->actingAs($this->super(), 'web')->get(route('admin.mail.index', ['status' => 'failed']))->assertOk()->assertSee('failed');
    }

    public function test_test_email_and_permissions(): void
    {
        Mail::fake();
        $this->actingAs($this->super(), 'web')->post(route('admin.mail.test'), ['to' => 'me@example.test'])->assertSessionHasErrors('to');
        auth('web')->logout();
        $this->switchOn();
        $this->actingAs($this->super(), 'web')->post(route('admin.mail.test'), ['to' => 'me@example.test'])->assertSessionHasNoErrors();
        Mail::assertSent(Notice::class, fn ($m) => $m->hasTo('me@example.test'));

        $role = Role::create(['name' => 'Mail Viewer', 'permissions' => ['mail.view']]);
        $viewer = User::create(['name' => 'V', 'email' => 'v@test.local', 'password' => 'secret123', 'is_active' => true, 'role_id' => $role->id]);
        $this->actingAs($viewer, 'web')->get(route('admin.mail.index'))->assertOk()->assertSee('View only');
        $this->put(route('admin.mail.update'), ['mail_encryption' => 'tls'])->assertForbidden();
        $this->post(route('admin.mail.test'), ['to' => 'x@example.test'])->assertForbidden();
        $this->actingAs(User::create(['name' => 'N', 'email' => 'n@test.local', 'password' => 'secret123', 'is_active' => true,
            'role_id' => Role::create(['name' => 'No Mail', 'permissions' => ['schemes.view']])->id]), 'web')->get(route('admin.mail.index'))->assertForbidden();
    }

    public function test_forgot_password_by_email(): void
    {
        Mail::fake();
        $this->switchOn();
        $c = Cadre::create(['name' => 'Ilango', 'phone' => '9000000009', 'email' => 'ilango@example.test', 'district' => 'Salem', 'password' => 'oldpass12', 'status' => 'verified', 'level' => 'member']);

        $this->get('/portal/login')->assertSee('forgot-password');
        $this->post('/portal/forgot-password', ['email' => 'nobody@example.test'])->assertSessionHas('status'); // same answer
        $this->post('/portal/forgot-password', ['email' => 'ilango@example.test'])->assertSessionHas('status');

        $url = null;
        Mail::assertSent(Notice::class, function ($m) use (&$url) { $url = $m->actionUrl; return $m->hasTo('ilango@example.test'); });
        $this->assertStringContainsString('/portal/reset-password/', $url);
        parse_str(parse_url($url, PHP_URL_QUERY), $q);
        $token = basename(parse_url($url, PHP_URL_PATH));

        $this->get($url)->assertOk();
        $this->post('/portal/reset-password', ['token' => 'wrong', 'email' => 'ilango@example.test', 'password' => 'newpass12', 'password_confirmation' => 'newpass12'])
            ->assertSessionHasErrors('email');
        $this->post('/portal/reset-password', ['token' => $token, 'email' => $q['email'], 'password' => 'newpass12', 'password_confirmation' => 'newpass12'])
            ->assertRedirect(route('portal.login'));
        $this->post('/portal/login', ['login' => 'ilango@example.test', 'password' => 'newpass12'])->assertRedirect(route('portal.dashboard'));
    }
}
