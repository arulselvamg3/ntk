<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Suggestion box: cadres send ideas and feedback; the IT Wing replies from the admin. */
class SuggestionController extends Controller
{
    public function index(Request $request)
    {
        $words = trim((string) $request->q);

        return view('portal.suggestions', [
            'items' => auth('cadre')->user()->suggestions()
                ->when($words !== '', fn ($q) => $q->where(fn ($w) => $w->where('subject', 'like', "%{$words}%")->orWhere('message', 'like', "%{$words}%")))
                ->tap(fn ($q) => \App\Support\ListFilter::dateRange($q, $request))
                ->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'topic' => ['required', Rule::in(array_keys(Portal::SUGGESTION_TOPICS))],
            'subject' => 'required|string|max:160',
            'message' => 'required|string|min:10|max:4000',
        ]);
        $suggestion = auth('cadre')->user()->suggestions()->create($d);
        \App\Support\Notify::adminNewSuggestion($suggestion);

        return back()->with('success', __('Thank you! Your suggestion has reached the IT Wing.'));
    }
}
