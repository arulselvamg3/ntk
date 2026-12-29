<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Resource;
use App\Models\ResourceDownload;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** The verified resource library: browse, read how to use, download. */
class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $cadre = auth('cadre')->user();
        $kind = array_key_exists($request->kind, Portal::KINDS) ? $request->kind : null;
        $topic = $request->topic ? Category::where('slug', $request->topic)->first() : null;

        $items = Resource::for($cadre)->with('category')
            ->when($kind, fn ($q) => $q->where('kind', $kind))
            ->when($topic, fn ($q) => $q->where('category_id', $topic->id))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")->orWhere('title_ta', 'like', "%{$s}%")))
            ->latest()->paginate(18)->withQueryString();

        return view('portal.library.index', [
            'items' => $items, 'kind' => $kind, 'topic' => $topic,
            'topics' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function show(Resource $resource)
    {
        abort_unless($resource->visibleTo(auth('cadre')->user()), 404);

        return view('portal.library.show', [
            'item' => $resource->load('category'),
            'related' => Resource::for(auth('cadre')->user())->where('id', '!=', $resource->id)
                ->where('category_id', $resource->category_id)->latest()->take(4)->get(),
            'shared' => $resource->id ? \App\Models\ForumThread::visible()->with('cadre')->where('resource_id', $resource->id)->latest()->take(6)->get() : collect(),
        ]);
    }

    /** Stream the private file (or send the cadre to the external link) and count the download. */
    public function download(Resource $resource)
    {
        $cadre = auth('cadre')->user();
        abort_unless($resource->visibleTo($cadre), 404);

        $hasFile = $resource->file_path && Storage::disk('local')->exists($resource->file_path);
        abort_unless($hasFile || $resource->external_url, 404);

        ResourceDownload::create(['resource_id' => $resource->id, 'cadre_id' => $cadre->id]);
        $resource->increment('download_count');

        return $hasFile
            ? Storage::disk('local')->download($resource->file_path, $resource->file_name ?: basename($resource->file_path))
            : redirect()->away($resource->external_url);
    }
}
