@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Role: '.$item->name : 'New Role')
@section('content')
@php
    $checked = old('permissions', $item->permissions ?? []);
    $mine = auth()->user()->permissionList();
    $group = null;
@endphp
<form class="box" method="post" action="{{ $item->exists ? route('admin.roles.update', $item) : route('admin.roles.store') }}" style="max-width:860px" id="role-form">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="row2">
        <div class="field"><label>Role name *</label><input type="text" name="name" value="{{ old('name', $item->name) }}" required placeholder="e.g. District media team">@error('name')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Description</label><input type="text" name="description" value="{{ old('description', $item->description) }}" placeholder="What this role is for"></div>
    </div>

    <div class="field"><label>Permissions</label>
        <div class="perm-presets">
            <button type="button" class="btn btn-light btn-sm" data-preset="all">Select all</button>
            <button type="button" class="btn btn-light btn-sm" data-preset="view">View only (everything)</button>
            <button type="button" class="btn btn-light btn-sm" data-preset="content">Full content, no system</button>
            <button type="button" class="btn btn-light btn-sm" data-preset="none">Clear</button>
        </div>
        <table class="perm-table">
            <tr><th>Module</th>@foreach(\App\Support\Access::ACTIONS as $label)<th>{{ $label }}</th>@endforeach<th></th></tr>
            @foreach(\App\Support\Access::MODULES as $module => [$label, $grp, $actions])
                @if($grp !== $group)
                    @php($group = $grp)
                    <tr class="grp"><td colspan="6">{{ $grp }}</td></tr>
                @endif
                <tr data-module="{{ $module }}" data-group="{{ $grp }}">
                    <td><b>{{ $label }}</b></td>
                    @foreach(array_keys(\App\Support\Access::ACTIONS) as $a)
                        <td>
                            @if(in_array($a, $actions, true))
                                @php($p = "$module.$a")
                                <input type="checkbox" name="permissions[]" value="{{ $p }}" data-action="{{ $a }}" @checked(in_array($p, $checked, true)) @disabled(! in_array($p, $mine, true)) title="{{ in_array($p, $mine, true) ? '' : 'You do not have this permission, so you cannot grant it' }}">
                            @else
                                <span class="na">—</span>
                            @endif
                        </td>
                    @endforeach
                    <td><button type="button" class="btn btn-light btn-sm rowall">All</button></td>
                </tr>
            @endforeach
        </table>
        <div class="hint">Ticking Add, Edit or Delete also gives View for that module. Changes apply to everyone with this role straight away.</div>
        @error('permissions')<div class="error">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-red">Save role</button> <a class="btn btn-light" href="{{ route('admin.roles.index') }}">Cancel</a>
</form>
@endsection
@push('scripts')
<script>
(() => {
    const form = document.getElementById('role-form');
    const boxes = [...form.querySelectorAll('input[name="permissions[]"]:not(:disabled)')];
    const set = (pred) => boxes.forEach(b => b.checked = pred(b));
    form.querySelectorAll('[data-preset]').forEach(btn => btn.addEventListener('click', () => {
        const p = btn.dataset.preset;
        if (p === 'all') set(() => true);
        if (p === 'none') set(() => false);
        if (p === 'view') set(b => b.dataset.action === 'view');
        if (p === 'content') set(b => ['Content', 'People'].includes(b.closest('tr').dataset.group));
    }));
    form.querySelectorAll('.rowall').forEach(btn => btn.addEventListener('click', () => {
        const row = [...btn.closest('tr').querySelectorAll('input:not(:disabled)')];
        const on = !row.every(b => b.checked);
        row.forEach(b => b.checked = on);
    }));
    // Add/Edit/Delete without View makes no sense: tick View automatically.
    boxes.forEach(b => b.addEventListener('change', () => {
        const view = b.closest('tr').querySelector('input[data-action="view"]');
        if (b.checked && b.dataset.action !== 'view' && view && !view.disabled) view.checked = true;
        if (!b.checked && b.dataset.action === 'view') b.closest('tr').querySelectorAll('input').forEach(x => { if (!x.disabled) x.checked = false; });
    }));
})();
</script>
@endpush
