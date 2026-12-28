<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends AdminController
{
    public function index(Request $request)
    {
        $items = User::with('role')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")))
            ->when($request->role === 'super', fn ($q) => $q->where('is_admin', true))
            ->when(is_numeric($request->role), fn ($q) => $q->where('role_id', $request->role))
            ->orderByDesc('is_admin')->orderBy('name')
            ->paginate(25)->withQueryString();

        return view('admin.users.index', ['items' => $items, 'roles' => Role::orderBy('name')->get()]);
    }

    public function create(Request $request)
    {
        return view('admin.users.form', ['item' => new User(['is_active' => true]), 'roles' => $this->assignableRoles($request->user())]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, new User);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created. They can now sign in at /admin.');
    }

    public function edit(Request $request, User $user)
    {
        $this->guardTarget($request->user(), $user);

        return view('admin.users.form', ['item' => $user, 'roles' => $this->assignableRoles($request->user())]);
    }

    public function update(Request $request, User $user)
    {
        $this->guardTarget($request->user(), $user);
        $user->update($this->validated($request, $user));

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        $this->guardTarget($request->user(), $user);

        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        if ($user->is_admin && $this->activeSuperAdmins() <= 1) {
            return back()->withErrors(['user' => 'This is the last super admin and cannot be deleted.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    /* ---------------------------------------------------------------- */

    private function validated(Request $request, User $user): array
    {
        $me = $request->user();
        $assignable = $this->assignableRoles($me)->pluck('id')->all();

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:190', Rule::unique('users')->ignore($user->id)],
            'password' => [$user->exists ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['nullable', Rule::in($assignable)],
        ], [
            'role_id.in' => 'You can only give a role whose permissions you already have yourself.',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        if (empty($data['password'])) {
            unset($data['password']); // keep the current password
        }

        // Only a super admin may make (or unmake) another super admin.
        $data['is_admin'] = $me->isSuperAdmin() ? $request->boolean('is_admin') : (bool) $user->is_admin;

        // Never lock yourself out, and never remove the last super admin.
        if ($user->is($me)) {
            $data['is_active'] = true;
            $data['is_admin'] = (bool) $me->is_admin;
            $data['role_id'] = $me->role_id; // changing your own role would be self-promotion
        }
        if ($user->exists && $user->is_admin && (! $data['is_admin'] || ! $data['is_active']) && $this->activeSuperAdmins() <= 1) {
            abort(back()->withErrors(['is_admin' => 'At least one active super admin is required.'])->withInput());
        }

        return $data;
    }

    /** Non-super admins may not touch super admins. */
    private function guardTarget(User $me, User $target): void
    {
        abort_if($target->is_admin && ! $me->isSuperAdmin(), 403, 'Only a super admin can change a super admin.');
    }

    /** Roles whose permissions are all held by $me — so nobody can hand out more than they have. */
    private function assignableRoles(User $me)
    {
        $mine = $me->permissionList();

        return Role::orderBy('name')->get()->filter(fn (Role $r) => ! array_diff($r->permissions ?? [], $mine))->values();
    }

    private function activeSuperAdmins(): int
    {
        return User::where('is_admin', true)->where('is_active', true)->count();
    }
}
