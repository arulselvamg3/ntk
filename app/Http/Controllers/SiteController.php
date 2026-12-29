<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Leader;
use App\Models\Message;
use App\Models\Page;
use App\Models\Scheme;
use App\Models\Video;
use App\Support\Audience;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        // Each topic becomes one stop on the scroll "road", carrying its own videos, photos and schemes.
        $stops = Category::orderBy('sort_order')->get()->map(function (Category $c) {
            $c->setRelation('topSchemes', $c->schemes()->published()->orderByDesc('is_featured')->orderBy('sort_order')->take(3)->get());
            $c->setRelation('topVideos', $c->videosQuery()->latest()->take(3)->get());
            $c->setRelation('topImages', $c->imagesQuery()->latest()->take(3)->get());
            $c->scheme_total = $c->schemes()->published()->count();
            $c->video_total = $c->videosQuery()->count();

            return $c;
        })->filter(fn ($c) => $c->scheme_total || $c->video_total)->values();

        // Hero slider: featured videos first, then the newest
        $slides = Video::published()->orderByDesc('is_featured')->latest('recorded_on')->latest()->take(6)->get();
        $featured = $slides->first();

        return view('site.home', [
            'stops' => $stops,
            'featured' => $featured,
            'slides' => $slides,
            'reels' => Video::published()->with('category', 'scheme.category')->latest('recorded_on')->latest()->take(12)->get(),
            'images' => GalleryImage::with('category')->latest()->take(10)->get(),
            'leader' => Leader::where('is_published', true)->orderBy('sort_order')->first(),
            'schemeCount' => Scheme::published()->count(),
            'videoCount' => Video::published()->count(),
        ]);
    }

    /** One page per topic: its videos, schemes and photos together. */
    public function topic(Category $category)
    {
        $all = Category::orderBy('sort_order')->get();

        return view('site.topic', [
            'category' => $category,
            'topics' => $all,
            'schemes' => $category->schemes()->published()->orderByDesc('is_featured')->orderBy('sort_order')->get(),
            'videos' => $category->videosQuery()->latest('recorded_on')->latest()->get(),
            'images' => $category->imagesQuery()->latest()->take(24)->get(),
            'next' => $all->firstWhere('sort_order', '>', $category->sort_order) ?? $all->first(),
        ]);
    }

    public function schemes(Request $request)
    {
        $topics = Category::orderBy('sort_order')->get();
        $active = $request->query('category');
        $for = array_key_exists((string) $request->query('for'), Audience::ALL) ? $request->query('for') : null;

        $schemes = Scheme::published()->with('category')
            ->when($active, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $active)))
            ->when($for, fn ($q) => $q->where('who_benefits', 'like', "%{$for}%"))
            ->when($request->query('q'), fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$s}%")->orWhere('title_ta', 'like', "%{$s}%")
                ->orWhere('summary', 'like', "%{$s}%")->orWhere('summary_ta', 'like', "%{$s}%")))
            ->orderByDesc('is_featured')->orderBy('sort_order')->paginate(12)->withQueryString();

        return view('site.schemes', compact('schemes', 'topics', 'active', 'for'));
    }

    public function scheme(Scheme $scheme)
    {
        abort_unless($scheme->is_published, 404);
        $scheme->load(['category', 'images', 'videos' => fn ($q) => $q->published()]);

        $related = Scheme::published()->with('category')->where('id', '!=', $scheme->id)
            ->when($scheme->category_id, fn ($q) => $q->where('category_id', $scheme->category_id))
            ->take(3)->get();
        if ($related->isEmpty()) {
            $related = Scheme::published()->with('category')->where('id', '!=', $scheme->id)->inRandomOrder()->take(3)->get();
        }

        return view('site.scheme', compact('scheme', 'related'));
    }

    public function videos(Request $request)
    {
        $type = array_key_exists((string) $request->query('type'), Video::TYPES) ? $request->query('type') : null;
        $topics = Category::orderBy('sort_order')->get();
        $topic = $request->query('topic') ? $topics->firstWhere('slug', $request->query('topic')) : null;

        $videos = ($topic ? $topic->videosQuery() : Video::published())
            ->with(['category', 'scheme.category'])
            ->when($type, fn ($q) => $q->where('type', $type))
            ->latest('recorded_on')->latest()->paginate(12)->withQueryString();

        return view('site.videos', compact('videos', 'type', 'topics', 'topic'));
    }

    public function video(Video $video)
    {
        abort_unless($video->is_published, 404);
        $video->load(['scheme', 'category']);
        $more = Video::published()->where('id', '!=', $video->id)->latest()->take(6)->get();

        return view('site.video', compact('video', 'more'));
    }

    public function gallery(Request $request)
    {
        $albums = Album::where('is_published', true)->withCount('images')->latest('event_date')->get();
        $album = $request->query('album') ? $albums->firstWhere('slug', $request->query('album')) : null;

        $images = GalleryImage::with(['album', 'scheme', 'category'])
            ->when($album, fn ($q) => $q->where('album_id', $album->id))
            ->latest()->paginate(24)->withQueryString();

        return view('site.gallery', compact('albums', 'album', 'images'));
    }

    public function leaders()
    {
        return view('site.leaders', [
            'leaders' => Leader::where('is_published', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function page(Page $page)
    {
        abort_unless($page->is_published, 404);

        return view('site.page', compact('page'));
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function join()
    {
        return view('site.join');
    }

    public function storeMessage(Request $request)
    {
        $type = $request->input('type') === 'join' ? 'join' : 'contact';

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ($type === 'join' ? 'required' : 'nullable').'|string|max:20',
            'email' => 'nullable|email|max:150',
            'district' => 'nullable|string|max:100',
            'subject' => 'nullable|string|max:200',
            'message' => ($type === 'contact' ? 'required' : 'nullable').'|string|max:3000',
        ]);

        $message = Message::create($data + ['type' => $type]);
        \App\Support\Notify::adminNewMessage($message);

        return back()->with('success', $type === 'join'
            ? __('Thank you for joining! Our team will call you soon.')
            : __('Thank you! We have received your message.'));
    }
}
