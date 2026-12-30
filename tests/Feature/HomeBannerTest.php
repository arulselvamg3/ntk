<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomeBannerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::firstOrCreate(['email' => 'boss@test.local'], ['name' => 'Boss', 'password' => 'secret123', 'is_admin' => true, 'is_active' => true]);
    }

    public function test_home_page_without_a_banner_video_keeps_the_blurred_background(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-hero-video', false)->assertDontSee('has-video', false);
    }

    public function test_admin_uploads_the_banner_video_and_the_home_page_plays_it(): void
    {
        $this->actingAs($this->admin(), 'web')->get(route('admin.banner.index'))->assertOk()->assertSee('Background video');

        $this->actingAs($this->admin(), 'web')->put(route('admin.banner.update'), [
            'video' => UploadedFile::fake()->create('clip.mp4', 900, 'video/mp4'),
            'on' => '1', 'zoom' => 128, 'anchor' => 'center top', 'focus_m' => 70, 'dark' => 55,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $path = Setting::get('banner_video');
        $this->assertStringStartsWith('banner/', $path);
        Storage::disk('public')->assertExists($path);

        $this->get('/')->assertOk()
            ->assertSee('hero has-video', false)
            ->assertSee('data-hero-video', false)
            ->assertSee('--bz:1.28;--bo:center top;--bf:70%;--bd:0.55', false);

        // switched off: back to the old background, file kept
        $this->actingAs($this->admin(), 'web')->put(route('admin.banner.update'), [
            'zoom' => 100, 'anchor' => 'left top', 'focus_m' => 50, 'dark' => 30,
        ])->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('data-hero-video', false);
        Storage::disk('public')->assertExists($path);

        // removed: file deleted
        $this->actingAs($this->admin(), 'web')->put(route('admin.banner.update'), [
            'on' => '1', 'remove_video' => '1', 'zoom' => 100, 'anchor' => 'left top', 'focus_m' => 50, 'dark' => 30,
        ]);
        Storage::disk('public')->assertMissing($path);
        $this->assertNull(Setting::get('banner_video'));
    }

    public function test_banner_rejects_other_files_and_bad_framing(): void
    {
        $this->actingAs($this->admin(), 'web')->put(route('admin.banner.update'), [
            'video' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
            'zoom' => 300, 'anchor' => 'everywhere', 'focus_m' => 70, 'dark' => 55,
        ])->assertSessionHasErrors(['video', 'zoom', 'anchor']);
    }
}
