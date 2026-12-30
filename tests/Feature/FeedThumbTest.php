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

    public function test_download_button_for_facebook_and_note_for_youtube(): void
    {
        Http::fake([
            'facebook-video-downloader.fly.dev/*' => Http::sequence()
                ->push(['success' => true, 'links' => ['Download Low Quality' => 'https://video-x.xx.fbcdn.net/v/low.mp4?a=1', 'Download High Quality' => 'https://video-x.xx.fbcdn.net/v/hd.mp4?a=1']])
                ->push(['success' => true, 'links' => ['Download High Quality' => 'https://evil.example.com/x.mp4']]),
        ]);
        $cadre = Cadre::create(['name' => 'Kayal', 'phone' => '9000000001', 'email' => 'k@test.local', 'district' => 'Madurai',
            'password' => 'password1', 'status' => 'verified', 'level' => 'member']);
        $fb = Resource::create(['kind' => 'video', 'title' => 'FB speech', 'slug' => 'fb', 'external_url' => 'https://www.facebook.com/watch/?v=123',
            'clip_date' => today()->toDateString(), 'min_level' => 'member', 'is_published' => true]);
        $yt = Resource::create(['kind' => 'video', 'title' => 'YT speech', 'slug' => 'yt', 'external_url' => 'https://youtu.be/abcdefghijk',
            'clip_date' => today()->toDateString(), 'min_level' => 'member', 'is_published' => true]);
        $other = Resource::create(['kind' => 'video', 'title' => 'FB two', 'slug' => 'fb2', 'external_url' => 'https://www.facebook.com/watch/?v=456',
            'clip_date' => today()->toDateString(), 'min_level' => 'member', 'is_published' => true]);

        $this->actingAs($cadre, 'cadre')->get('/portal/library/fb')->assertSee('/portal/library/fb/save');
        $this->get('/portal/library/fb/save')->assertRedirect('https://video-x.xx.fbcdn.net/v/hd.mp4?a=1&dl=1');
        $this->assertSame(1, $fb->fresh()->download_count);
        $this->get('/portal/library/fb/save')->assertRedirect('https://video-x.xx.fbcdn.net/v/hd.mp4?a=1&dl=1'); // cached: Facebook asked once
        Http::assertSentCount(1);

        $this->from('/portal/library/fb2')->get('/portal/library/fb2/save')->assertRedirect('/portal/library/fb2')->assertSessionHasErrors('download'); // not a Facebook file server

        $this->get('/portal/library/yt')->assertDontSee('/portal/library/yt/save')->assertSee('does not allow downloads');
        $this->get('/portal/library/yt/save')->assertSessionHasErrors('download');

        $yt->update(['download_url' => 'https://drive.google.com/file/d/x/view']);
        $this->get('/portal/library/yt')->assertSee('Download original')->assertDontSee('does not allow downloads');
    }

    public function test_feed_is_grouped_by_source_video(): void
    {
        $cadre = Cadre::create(['name' => 'Kayal', 'phone' => '9000000001', 'email' => 'k@test.local', 'district' => 'Madurai',
            'password' => 'password1', 'status' => 'verified', 'level' => 'member']);
        foreach (['cm' => 'CM water speech', 'farm' => 'Farmers rally'] as $slug => $title) {
            Resource::create(['kind' => 'video', 'title' => $title, 'slug' => $slug, 'external_url' => 'https://youtu.be/abcdefghijk',
                'clip_date' => today()->toDateString(), 'min_level' => 'member', 'is_published' => true]);
        }
        $this->actingAs($cadre, 'cadre')->post('/portal/library/cm/post', ['links' => [['url' => 'https://youtube.com/shorts/aaaaaaaaaaa', 'caption' => 'Water cut one'], ['url' => 'https://youtube.com/shorts/bbbbbbbbbbb', 'caption' => 'Water cut two']]]);
        $this->travel(1)->minutes();
        $this->post('/portal/library/farm/post', ['links' => [['url' => 'https://youtube.com/shorts/ccccccccccc', 'caption' => 'Farm cut']]]);
        $board = \App\Models\ForumBoard::where('is_official', false)->first();
        ForumThread::create(['board_id' => $board->id, 'cadre_id' => $cadre->id, 'title' => 'My own poster', 'body' => 'x', 'link_url' => 'https://youtube.com/shorts/ddddddddddd', 'last_activity_at' => now()])->forceFill(['created_at' => now()->subDay()])->save();

        $this->get('/portal/feed')->assertOk()
            ->assertSeeInOrder(['Farmers rally', 'Farm cut', 'CM water speech', 'Water cut', 'Other posts', 'My own poster'])
            ->assertSee('2 reels')->assertSee('1 reel');
        $this->get('/portal/feed?video=cm')->assertSee('Water cut one')->assertDontSee('Farm cut')->assertDontSee('Other posts');
        $this->get('/portal/feed?q=Farm')->assertSee('Farmers rally')->assertDontSee('CM water speech');
    }
}
