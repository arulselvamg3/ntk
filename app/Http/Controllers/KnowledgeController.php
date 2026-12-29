<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\KbArticle;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Knowledge base on the public site. Public articles are open to everyone;
 * "cadres only" articles appear for verified cadres signed in to the portal.
 */
class KnowledgeController extends Controller
{
    private function isCadre(): bool
    {
        return (bool) auth('cadre')->user()?->isVerified();
    }

    public function index(Request $request)
    {
        $type = array_key_exists($request->type, Portal::KB_TYPES) ? $request->type : null;
        $topic = $request->topic ? Category::where('slug', $request->topic)->first() : null;

        $items = KbArticle::published()->with('category')
            ->when(! $this->isCadre(), fn ($q) => $q->where('is_public', true))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($topic, fn ($q) => $q->where('category_id', $topic->id))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")->orWhere('title_ta', 'like', "%{$s}%")
                ->orWhere('claim', 'like', "%{$s}%")->orWhere('claim_ta', 'like', "%{$s}%")))
            ->latest('updated_at')->paginate(18)->withQueryString();

        return view('site.knowledge.index', [
            'items' => $items, 'type' => $type, 'topic' => $topic,
            'topics' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function show(KbArticle $article)
    {
        abort_unless($article->is_published, 404);
        if (! $article->is_public && ! $this->isCadre()) {
            return redirect()->guest(route('portal.login'));
        }
        DB::table('kb_articles')->where('id', $article->id)->increment('views'); // without touching updated_at

        return view('site.knowledge.show', [
            'article' => $article->load('category'),
            'related' => KbArticle::published()->where('id', '!=', $article->id)
                ->when(! $this->isCadre(), fn ($q) => $q->where('is_public', true))
                ->where(fn ($q) => $q->where('category_id', $article->category_id)->orWhere('type', $article->type))
                ->latest('updated_at')->take(4)->get(),
        ]);
    }
}
