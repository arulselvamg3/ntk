<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cadre;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Cadre registration & verification for the IT Wing portal. */
class CadreController extends AdminController
{
    public function index(Request $request)
    {
        $items = $this->filtered($request)->latest()->paginate(25)->withQueryString();
        $counts = Cadre::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');

        return view('admin.cadres.index', compact('items', 'counts'));
    }

    public function create()
    {
        return view('admin.cadres.form', ['item' => new Cadre(['status' => 'verified', 'level' => 'member'])]);
    }

    public function store(Request $request)
    {
        $d = $this->data($request);
        $this->stampVerification($d, null);
        Cadre::create($d);

        return redirect()->route('admin.cadres.index')->with('success', 'Cadre added.');
    }

    public function edit(Cadre $cadre)
    {
        return view('admin.cadres.form', ['item' => $cadre]);
    }

    public function update(Request $request, Cadre $cadre)
    {
        $d = $this->data($request, $cadre);
        $this->stampVerification($d, $cadre);
        $changed = isset($d['status']) && $cadre->status !== $d['status'];
        $cadre->update($d);
        if ($changed) {
            \App\Support\Notify::cadreStatus($cadre);
        }

        return redirect()->route('admin.cadres.index')->with('success', 'Cadre updated.');
    }

    /** Quick approve / reject / suspend from the list. */
    public function status(Request $request, Cadre $cadre)
    {
        $d = $request->validate([
            'status' => ['required', Rule::in(array_keys(Portal::STATUSES))],
            'status_note' => 'nullable|string|max:500',
        ]);
        $this->stampVerification($d, $cadre);
        $changed = $cadre->status !== $d['status'];
        $cadre->update($d);
        if ($changed) {
            \App\Support\Notify::cadreStatus($cadre);
        }

        return back()->with('success', $cadre->name.': '.Portal::STATUSES[$d['status']].'.');
    }

    public function destroy(Cadre $cadre)
    {
        $cadre->delete();

        return back()->with('success', 'Cadre removed.');
    }

    /** Download the (filtered) cadre list as CSV — opens in Excel. */
    public function export(Request $request)
    {
        $rows = $this->filtered($request)->with('verifier')->orderBy('name')->cursor();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Tamil names correctly
            fputcsv($out, ['Name', 'Phone', 'Email', 'District', 'Country (if abroad)', 'Constituency', 'Member ID', 'Status', 'Level', 'Registered', 'Verified', 'Verified by', 'Last sign-in']);
            foreach ($rows as $c) {
                fputcsv($out, [$c->name, $c->phone, $c->email, $c->district, $c->country, $c->constituency, $c->member_id, $c->status_label, $c->level_label,
                    $c->created_at?->format('Y-m-d'), $c->verified_at?->format('Y-m-d'), $c->verifier?->name, $c->last_login_at?->format('Y-m-d H:i')]);
            }
            fclose($out);
        }, 'ntk-cadres-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(Request $request)
    {
        return Cadre::query()
            ->when(array_key_exists((string) $request->status, Portal::STATUSES), fn ($q) => $q->where('status', $request->status))
            ->when(array_key_exists((string) $request->level, Portal::LEVELS), fn ($q) => $q->where('level', $request->level))
            ->when($request->district, fn ($q, $d) => $q->where('district', $d))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                ->orWhere('phone', 'like', '%'.preg_replace('/\D/', '', $s).'%')->orWhere('email', 'like', "%{$s}%")));
    }

    private function data(Request $request, ?Cadre $c = null): array
    {
        $place = Portal::placeAndPhone($request, $c?->id, false);
        $d = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['nullable', 'email', 'max:190', Rule::unique('cadres', 'email')->ignore($c?->id)],
            'constituency' => 'nullable|string|max:120',
            'member_id' => 'nullable|string|max:60',
            'about' => 'nullable|string|max:500',
            'socials' => 'nullable|array',
            'socials.*' => 'nullable|url:http,https|max:255',
            'status' => ['required', Rule::in(array_keys(Portal::STATUSES))],
            'level' => ['required', Rule::in(array_keys(Portal::LEVELS))],
            'status_note' => 'nullable|string|max:500',
            'password' => [$c ? 'nullable' : 'required', 'string', 'min:8'],
        ]);
        $d['socials'] = array_filter($d['socials'] ?? []);
        $d += $place;
        if (! $d['phone'] && ! $d['email']) {
            throw \Illuminate\Validation\ValidationException::withMessages(['email' => 'Give a mobile number or an email: the cadre signs in with one of them.']);
        }
        if (empty($d['password'])) {
            unset($d['password']);
        }

        return $d;
    }

    /** Record who verified a cadre and when, the first time they become verified. */
    private function stampVerification(array &$d, ?Cadre $c): void
    {
        if (($d['status'] ?? null) === 'verified' && (! $c || ! $c->verified_at)) {
            $d['verified_at'] = now();
            $d['verified_by'] = auth()->id();
        }
    }
}
