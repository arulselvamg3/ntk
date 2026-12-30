<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Support\Access;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends AdminController
{
    public function index(Request $request)
    {
        return view('admin.roles.index', ['items' => Role::withCount('users')->orderBy('name')
            ->when(trim((string) $request->q), fn ($w, $t) => $w->where('name', 'like', "%{$t}%"))
            ->paginate(20)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.roles.form', ['item' => new Role(['permissions' => []])]);
    }

    public function store(Request $request)
    {
        Role::create($this->validated($request, new Role));

        return redirect()->route('admin.roles.index')->with('success', 'Role created. Assign it to people under Users.');
    }

    public function edit(Request $request, Role $role)
    {
        $this->guardOwnRole($request, $role);

        return view('admin.roles.form', ['item' => $role]);
    }

    public function update(Request $request, Role $role)
    {
        $this->guardOwnRole($request, $role);
        $role->update($this->validated($request, $role));

        return redirect()->route('admin.roles.index')->with('success', 'Role updated. It applies to its users straight away.');
    }

    public function destroy(Request $request, Role $role)
    {
        $this->guardOwnRole($request, $role);

        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'Move this role\'s '.$role->users()->count().' user(s) to another role before deleting it.']);
        }
        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted.');
    }

    private function validated(Request $request, Role $role): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('roles')->ignore($role->id)],
            'description' => 'nullable|string|max:190',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $wanted = Access::clean($data['permissions'] ?? []);

        // A permission to add/edit/delete is useless without seeing the list, so "view" comes with it.
        foreach ($wanted as $p) {
            $module = explode('.', $p)[0];
            if (! in_array("$module.view", $wanted, true)) {
                $wanted[] = "$module.view";
            }
        }

        // Nobody can grant a permission they do not hold themselves.
        $mine = $request->user()->permissionList();
        if ($extra = array_diff($wanted, $mine)) {
            abort(back()->withErrors(['permissions' => 'You cannot grant permissions you do not have: '.implode(', ', $extra)])->withInput());
        }

        $data['permissions'] = Access::clean($wanted);

        return $data;
    }

    /** People cannot widen their own role (that would be self-promotion). */
    private function guardOwnRole(Request $request, Role $role): void
    {
        $me = $request->user();
        abort_if(! $me->isSuperAdmin() && $me->role_id === $role->id, 403, 'You cannot change your own role. Ask a super admin.');
    }
}
