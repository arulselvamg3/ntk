<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cadre;
use App\Models\Category;
use App\Models\ForumThread;
use App\Models\Resource;
use App\Models\ResourceAction;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** The verified resource library handed out to cadres. Files are kept private; cadres download them through the portal. */
class ResourceController extends AdminController
{
    public function index(Request $request)
    {
        $items = Resource::with('category')->withStats()
            ->when(array_key_exists((string) $request->kind, Portal::KINDS), fn ($q) => $q->where('kind', $request->kind))
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest()->paginate(20)->withQueryString();

        $cadreTotal = Cadre::where('status', 'verified')->count();

        return view('admin.resources.index', compact('items', 'cadreTotal'));
    }

    /** Who did what with this item: every verified cadre with opened / shared / posted. */
    public function track(Request $request, Resource $resource)
    {
        $acts = ResourceAction::where('resource_id', $resource->id)->get()->groupBy('cadre_id');
        $posts = ForumThread::where('resource_id', $resource->id)->whereNotNull('cadre_id')->where('is_hidden', false)->latest()->get()->groupBy('cadre_id');
        $district = $request->district;

        $rows = Cadre::where('status', 'verified')->when($district, fn ($q) => $q->where('district', $district))
            ->orderBy('name')->get(['id', 'name', 'district', 'phone'])
            ->map(function ($c) use ($acts, $posts) {
                $mine = $acts->get($c->id, collect());

                return (object) [
                    'cadre' => $c,
                    'opened' => $mine->firstWhere('action', 'open')?->created_at,
                    'shared' => $mine->where('action', 'share')->pluck('platform')->all(),
                    'posts' => $posts->get($c->id, collect()),
                ];
            });

        $summary = [
            'total' => $rows->count(),
            'opened' => $rows->filter(fn ($r) => $r->opened)->count(),
            'shared' => $rows->filter(fn ($r) => $r->shared)->count(),
            'posted' => $rows->filter(fn ($r) => $r->posts->count())->count(),
        ];
        $show = in_array($request->show, ['done', 'todo'], true) ? $request->show : null;
        if ($show) {
            $rows = $rows->filter(fn ($r) => $show === 'done' ? $r->posts->count() > 0 : $r->posts->isEmpty())->values();
        }

        return view('admin.resources.track', [
            'item' => $resource, 'rows' => $rows, 'summary' => $summary, 'show' => $show, 'district' => $district,
            'districts' => Cadre::where('status', 'verified')->whereNotNull('district')->distinct()->orderBy('district')->pluck('district'),
        ]);
    }

    public function create(Request $request)
    {
        $kind = array_key_exists((string) $request->kind, Portal::KINDS) ? $request->kind : 'video';

        return view('admin.resources.form', ['item' => new Resource(['is_published' => true, 'kind' => $kind, 'min_level' => 'member', 'clip_date' => now()]),
            'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function store(Request $request)
    {
        $d = $this->data($request);
        $d['created_by'] = auth()->id();
        \App\Support\Push::newVideo(Resource::create($d));

        return redirect()->route('admin.resources.index')->with('success', 'Resource added.');
    }

    public function edit(Resource $resource)
    {
        return view('admin.resources.form', ['item' => $resource, 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Resource $resource)
    {
        $wasLive = $resource->is_published && $resource->clip_date?->isToday();
        $resource->update($this->data($request, $resource));
        if (! $wasLive) {
            \App\Support\Push::newVideo($resource); // published today, or moved to today
        }

        return redirect()->route('admin.resources.index')->with('success', 'Resource updated.');
    }

    public function destroy(Resource $resource)
    {
        if ($resource->file_path) {
            Storage::disk('local')->delete($resource->file_path);
        }
        $this->deleteFiles($resource, ['thumbnail']);
        $resource->delete();

        return back()->with('success', 'Resource deleted.');
    }

    /** Let CMS users check the private file. */
    public function download(Resource $resource)
    {
        abort_unless($resource->file_path && Storage::disk('local')->exists($resource->file_path), 404);

        return Storage::disk('local')->download($resource->file_path, $resource->file_name ?: basename($resource->file_path));
    }

    private function data(Request $request, ?Resource $r = null): array
    {
        $maxKb = (int) config('portal.max_upload_kb', 40960);
        $d = $request->validate([
            'kind' => ['required', Rule::in(array_keys(Portal::KINDS))],
            'clip_date' => 'nullable|date',
            'title' => 'required|max:200', 'title_ta' => 'nullable|max:200', 'slug' => 'nullable|max:220',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable', 'description_ta' => 'nullable',
            'usage_notes' => 'nullable', 'usage_notes_ta' => 'nullable', 'sources' => 'nullable|max:5000',
            'external_url' => 'nullable|url:http,https|max:255',
            'download_url' => 'nullable|url:http,https|max:255',
            'file' => "nullable|file|max:{$maxKb}|mimes:mp4,mov,webm,mkv,jpg,jpeg,png,webp,gif,svg,pdf,doc,docx,ppt,pptx,xls,xlsx,txt,srt,zip,mp3,m4a,wav,ogg,psd,ai",
            'thumbnail' => 'nullable|image|max:4096',
            'min_level' => ['required', Rule::in(array_keys(Portal::LEVELS))],
        ], ['file.max' => 'The file is larger than this server allows. Upload it to Google Drive / YouTube and paste the link instead.']);
        unset($d['file']);

        $d['slug'] = $this->uniqueSlug(Resource::class, $d['slug'] ?? null, $d['title'], $r?->id);
        $d['thumbnail'] = $this->upload($request, 'thumbnail', 'resources', $r?->thumbnail);
        $d['is_published'] = $request->boolean('is_published');
        $d['clip_date'] = $d['clip_date'] ?? ($r?->clip_date ?? now())->toDateString();

        // The file goes to the private disk; only the portal hands it out.
        if ($request->boolean('remove_file') && $r?->file_path) {
            Storage::disk('local')->delete($r->file_path);
            $d += ['file_path' => null, 'file_name' => null, 'file_size' => null];
        }
        if ($request->hasFile('file')) {
            if ($r?->file_path) {
                Storage::disk('local')->delete($r->file_path);
            }
            $f = $request->file('file');
            $d['file_path'] = $f->store('resources', 'local');
            $d['file_name'] = $f->getClientOriginalName();
            $d['file_size'] = $f->getSize();
        }

        $hasFile = ! empty($d['file_path']) || ($r?->file_path && ! array_key_exists('file_path', $d));
        if (! $hasFile && empty($d['external_url'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['file' => 'Upload a file or paste a link (Google Drive, YouTube…).']);
        }

        return $d;
    }
}
