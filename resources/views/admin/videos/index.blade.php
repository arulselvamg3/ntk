@extends('layouts.admin')
@section('title', 'Videos & Speeches')
@section('actions')@allowed('videos.create')
    <a class="btn btn-gold" href="{{ route('admin.videos.create', ['type' => 'explanation']) }}">+ Explanation</a>
    <a class="btn btn-red" href="{{ route('admin.videos.create', ['type' => 'speech']) }}">+ Speech</a>
@endallowed @endsection
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        <select name="type" onchange="this.form.submit()"><option value="">All types</option>
            @foreach(\App\Models\Video::TYPES as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach
        </select>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search…"><button class="btn btn-light">Search</button>
    </form>
    <table>
        <tr><th></th><th>Title</th><th>Type</th><th>Speaker</th><th>Linked scheme</th><th>Status</th><th></th></tr>
        @forelse($items as $v)
            <tr>
                <td><img class="thumb" src="{{ $v->thumb_url }}" alt=""></td>
                <td><b>{{ $v->title }}</b><br><small>{{ $v->recorded_on?->format('d M Y') }}</small></td>
                <td><span class="pill {{ $v->type === 'speech' ? 'gold' : '' }}">{{ $v->type_label }}</span></td>
                <td>{{ $v->speaker }}</td>
                <td>{{ $v->scheme->title ?? '—' }}</td>
                <td>{!! $v->is_published ? '<span class="pill on">Published</span>' : '<span class="pill off">Draft</span>' !!}</td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="{{ route('videos.show', $v) }}" target="_blank">View</a>
                    @allowed('videos.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.videos.edit', $v) }}">Edit</a>@endallowed
                    @allowed('videos.delete')@include('admin.partials.delete', ['action' => route('admin.videos.destroy', $v)])@endallowed
                </td>
            </tr>
        @empty <tr><td colspan="7" class="empty">No videos yet. Paste a YouTube link to add one.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
