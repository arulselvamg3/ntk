<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\KbArticle;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Knowledge base: ideology, governance models, problem & solution notes and fact checks. */
class KnowledgeController extends AdminController
{
    public function index(Request $request)
    {
        $items = KbArticle::with('category')
            ->when(array_key_exists((string) $request->type, Portal::KB_TYPES), fn ($q) => $q->where('type', $request->type))
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest('updated_at')->paginate(20)->withQueryString();

        return view('admin.knowledge.index', compact('items'));
    }

    public function create(Request $request)
    {
        $type = array_key_exists((string) $request->type, Portal::KB_TYPES) ? $request->type : 'solution';

        return view('admin.knowledge.form', ['item' => new KbArticle(['type' => $type, 'is_public' => true, 'is_published' => true, 'reviewed_on' => now()]),
            'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function store(Request $request)
    {
        KbArticle::create($this->data($request));

        return redirect()->route('admin.knowledge.index')->with('success', 'Article added.');
    }

    public function edit(KbArticle $article)
    {
        return view('admin.knowledge.form', ['item' => $article, 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, KbArticle $article)
    {
        $article->update($this->data($request, $article));

        return redirect()->route('admin.knowledge.index')->with('success', 'Article updated.');
    }

    public function destroy(KbArticle $article)
    {
        $article->delete();

        return back()->with('success', 'Article deleted.');
    }

    private function data(Request $request, ?KbArticle $a = null): array
    {
        $d = $request->validate([
            'type' => ['required', Rule::in(array_keys(Portal::KB_TYPES))],
            'title' => 'required|max:200', 'title_ta' => 'nullable|max:200', 'slug' => 'nullable|max:220',
            'category_id' => 'nullable|exists:categories,id',
            'summary' => 'nullable|max:2000', 'summary_ta' => 'nullable|max:2000',
            'body' => 'nullable', 'body_ta' => 'nullable',
            'key_facts' => 'nullable|max:5000', 'key_facts_ta' => 'nullable|max:5000',
            'sources' => 'nullable|max:5000',
            'claim' => 'nullable|max:500', 'claim_ta' => 'nullable|max:500',
            'verdict' => ['nullable', Rule::in(array_keys(Portal::VERDICTS))],
            'reviewed_on' => 'nullable|date',
        ]);
        if ($d['type'] === 'factcheck' && empty($d['verdict'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['verdict' => 'A fact check needs a verdict.']);
        }
        if ($d['type'] !== 'factcheck') {
            $d['claim'] = $d['claim_ta'] = $d['verdict'] = null;
        }
        $d['slug'] = $this->uniqueSlug(KbArticle::class, $d['slug'] ?? null, $d['title'], $a?->id);
        $d['is_public'] = $request->boolean('is_public');
        $d['is_published'] = $request->boolean('is_published');

        return $d;
    }
}
