@extends('layouts.admin')
@section('title', 'Knowledge base & fact checks')
@section('actions')@allowed('knowledge.create')
    <a class="btn btn-red" href="{{ route('admin.knowledge.create', ['type' => 'factcheck']) }}">+ Fact check</a>
    <a class="btn btn-light" href="{{ route('admin.knowledge.create') }}">+ Article</a>
@endallowed @endsection
@section('content')
<div class="box">
    <p class="hint" style="margin-top:0">Ideology, governance models, problems & solutions and fact checks — each with key facts and sources. Public articles show at <a href="{{ route('knowledge.index') }}" target="_blank">{{ route('knowledge.index') }}</a>; "cadres only" articles need a portal sign-in.</p>
    <form class="filters" style="margin-bottom:14px">
        <select name="type" onchange="this.form.submit()"><option value="">All types</option>
            @foreach(\App\Support\Portal::KB_TYPES as $k => [$v])<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach</select>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search…"><button class="btn btn-light">Search</button>
    </form>
    <table>
        <tr><th>Title</th><th>Type</th><th>Topic</th><th>Audience</th><th>Checked</th><th>Views</th><th>Status</th><th></th></tr>
        @forelse($items as $a)
            <tr>
                <td><b>{{ $a->title }}</b>@if($a->title_ta)<br><small>{{ $a->title_ta }}</small>@endif</td>
                <td>{{ $a->type_label }}@if($a->verdict)<br><span class="pill" style="background:{{ $a->verdict_color }};color:#fff">{{ $a->verdict_label }}</span>@endif</td>
                <td>{{ $a->category?->name ?? '—' }}</td>
                <td>{{ $a->is_public ? 'Everyone' : 'Cadres only' }}</td>
                <td><small>{{ $a->reviewed_on?->format('d M Y') ?? '—' }}</small></td>
                <td>{{ $a->views }}</td>
                <td>{!! $a->is_published ? '<span class="pill on">Published</span>' : '<span class="pill off">Draft</span>' !!}</td>
                <td class="actions">
                    @if($a->is_published)<a class="btn btn-light btn-sm" href="{{ route('knowledge.show', $a) }}" target="_blank">View</a>@endif
                    @allowed('knowledge.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.knowledge.edit', $a) }}">Edit</a>@endallowed
                    @allowed('knowledge.delete')@include('admin.partials.delete', ['action' => route('admin.knowledge.destroy', $a)])@endallowed
                </td>
            </tr>
        @empty <tr><td colspan="8" class="empty">No articles yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
