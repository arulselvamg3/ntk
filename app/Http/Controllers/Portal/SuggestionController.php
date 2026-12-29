<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Suggestion box: cadres send ideas and feedback; the IT Wing replies from the admin. */
class SuggestionController extends Controller
{
    public function index()
    {
        return view('portal.suggestions', [
            'items' => auth('cadre')->user()->suggestions()->latest()->paginate(10),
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
