<?php

namespace App\Http\Controllers\Admin;

use App\Models\Suggestion;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Suggestions & feedback sent by cadres; the reply is shown to the cadre in the portal. */
class SuggestionController extends AdminController
{
    public function index(Request $request)
    {
        $items = Suggestion::with('cadre')
            ->when(array_key_exists((string) $request->status, Portal::SUGGESTION_STATUSES), fn ($q) => $q->where('status', $request->status))
            ->when(array_key_exists((string) $request->topic, Portal::SUGGESTION_TOPICS), fn ($q) => $q->where('topic', $request->topic))
            ->latest()->paginate(25)->withQueryString();
        $counts = Suggestion::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');

        return view('admin.suggestions.index', compact('items', 'counts'));
    }

    public function show(Suggestion $suggestion)
    {
        return view('admin.suggestions.show', ['item' => $suggestion->load(['cadre', 'replier'])]);
    }

    public function update(Request $request, Suggestion $suggestion)
    {
        $d = $request->validate([
            'status' => ['required', Rule::in(array_keys(Portal::SUGGESTION_STATUSES))],
            'reply' => 'nullable|string|max:4000',
        ]);
        $newReply = ($d['reply'] ?? null) !== $suggestion->reply;
        if ($newReply) {
            $d['replied_by'] = auth()->id();
            $d['replied_at'] = $d['reply'] ? now() : null;
        }
        $suggestion->update($d);
        if ($newReply && $suggestion->reply) {
            \App\Support\Notify::suggestionReply($suggestion);
        }

        return redirect()->route('admin.suggestions.index')->with('success', 'Suggestion updated.');
    }

    public function destroy(Suggestion $suggestion)
    {
        $suggestion->delete();

        return redirect()->route('admin.suggestions.index')->with('success', 'Suggestion deleted.');
    }
}
