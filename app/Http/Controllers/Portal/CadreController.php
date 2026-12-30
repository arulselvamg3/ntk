<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use Illuminate\Http\Request;

/** Fellow cadres, most active in the forum first: name, post count and social media pages only — no phone, email or address. */
class CadreController extends Controller
{
    public function index(Request $request)
    {
        $items = Cadre::where('status', 'verified')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->district, fn ($q, $d) => $q->where('district', $d))
            ->when($request->boolean('social'), fn ($q) => $q->whereNotNull('socials')->where('socials', '!=', '[]'))
            ->withPostCount()->paginate(40)->withQueryString(); // most active first

        return view('portal.cadres', compact('items'));
    }
}
