<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Cadre;
use Illuminate\Http\Request;

/** Fellow cadres: verified cadres' names and social media pages only — no phone, email or address. */
class CadreController extends Controller
{
    public function index(Request $request)
    {
        $items = Cadre::where('status', 'verified')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->boolean('social'), fn ($q) => $q->whereNotNull('socials')->where('socials', '!=', '[]'))
            ->orderBy('name')->paginate(40, ['id', 'name', 'socials', 'level'])->withQueryString();

        return view('portal.cadres', compact('items'));
    }
}
