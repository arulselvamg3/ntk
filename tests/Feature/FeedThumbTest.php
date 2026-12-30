<?php

namespace Tests\Feature;

use App\Models\Cadre;
use App\Models\ForumThread;
use App\Models\Resource;
use Database\Seeders\PortalSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Each reel in the Feed shows its own picture. */
class FeedThumbTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, PortalSeeder::class]);
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        $this->withSession(['locale' => 'en']);
        $this->withoutDefer();
        Storage::fake('public');
    }

    public function test_instagram_picture_is_saved_and_youtube_needs_none(): void
    {
        $im = imagecreatetruecolor(1080, 1350);
        ob_start();
        imagejpeg($im);
        $jpg = ob_get_clean();
        Http::fake([
            'www.instagram.com/reel/abc*' => Http::response('<html><head><meta property="og:image" content="https://scontent.cdninstagram.com/v/pic.jpg?x=1&amp;y=2"></head></html>'),
            'www.instagram.com/reel/nopic*' => Http::response('<html><head><title>Login</title></head></html>'),
            'scontent.cdninstagram.com/*' => Http::response($jpg, 200, ['Content-Type' => 'image/jpeg']),
        ]);

        $cadre = Cadre::create(['name' => 'Kayal', 'phone' => '9000000001', 'email' => 'k@test.local', 'district' => 'Madurai',
            'password' => 'password1', 'status' => 'verified', 'level' => 'member']);
        $r = Resource::create(['kind' => 'video', 'title' => 'CM speech', 'slug' => 'cm', 'external_url' => 'https://youtu.be/abcdefghijk',
            'clip_date' => today()->toDateString(), 'min_level' => 'member', 'is_published' => true]);

        $this->actingAs($cadre, 'cadre')->post('/portal/library/cm/post', ['links' => [
            ['url' => 'https://www.instagram.com/reel/abc/'], ['url' => 'https://www.instagram.com/reel/nopic/'], ['url' => 'https://youtube.com/shorts/aqz-KE-bpKQ'],
        ]])->assertSessionHasNoErrors();

        $ig = ForumThread::where('link_url', 'like', '%reel/abc%')->sole();
        $this->assertStringStartsWith('feed/', $ig->link_image);
        Storage::disk('public')->assertExists($ig->link_image);
        $this->assertSame(540, getimagesizefromstring(Storage::disk('public')->get($ig->link_image))[0], 'shrunk to 540px wide');

        $none = ForumThread::where('link_url', 'like', '%nopic%')->sole();
        $this->assertSame('-', $none->link_image);
        $this->assertSame($r->thumb_url, $none->reel_thumb, 'falls back to the video it was made from');

        $yt = ForumThread::where('link_url', 'like', '%shorts%')->sole();
        $this->assertNull($yt->link_image);
        $this->assertSame('https://i.ytimg.com/vi/aqz-KE-bpKQ/hqdefault.jpg', $yt->reel_thumb);
        Http::assertSentCount(3); // two Instagram pages and one picture; nothing for YouTube

        $this->get('/portal/feed')->assertOk()->assertSee('class="rtile"', false)
            ->assertSee('storage/'.$ig->link_image)->assertSee('i.ytimg.com/vi/aqz-KE-bpKQ');
    }
}
