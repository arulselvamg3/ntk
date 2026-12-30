@extends('layouts.admin')
@section('title', 'Resource library')
@section('actions')@allowed('resources.create')
    @foreach(\App\Support\Portal::KINDS as $k => [$label]) <a class="btn {{ $loop->first ? 'btn-red' : 'btn-light' }}" href="{{ route('admin.resources.create', ['kind' => $k]) }}">+ {{ $label }}</a>@endforeach
@endallowed @endsection
@section('content')
<div class="box">
    <p class="hint" style="margin-top:0">Verified files and links that registered cadres can download in the portal and use for reels, shorts and posts. Files stay private — only signed-in, verified cadres can download them.</p>
    <form class="filters" style="margin-bottom:14px">
        <select name="kind" onchange="this.form.submit()"><option value="">All types</option>
            @foreach(\App\Support\Portal::KINDS as $k => [$v])<option value="{{ $k }}" @selected(request('kind') === $k)>{{ $v }}</option>@endforeach</select>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search…"><button class="btn btn-light">Search</button>
    </form>
    <table>
        <tr><th></th><th>Title</th><th>Type</th><th>Topic</th><th>Who can see</th><th>Status</th><th></th></tr>
        @forelse($items as $r)
            <tr>
                <td>@if($r->thumb_url)<img class="thumb" src="{{ $r->thumb_url }}" alt="">@endif</td>
                <td><b>{{ $r->title }}</b>@if(! $r->file_path && ! $r->download_url && ! \App\Support\VideoSave::supports($r->external_url)) <a class="pill off" href="{{ route('admin.resources.edit', $r) }}" title="Cadres cannot download this video. Add the original file or its Google Drive link.">no download file</a>@endif<br><small>{{ $r->file_name ?: $r->external_url }}</small><br><small class="muted"><b>{{ $r->cadres_count }}</b>/{{ $cadreTotal }} cadres took part · <b>{{ $r->posts_count }}</b> {{ $r->posts_count == 1 ? 'post' : 'posts' }} · {{ $r->download_count }} downloads</small></td>
                <td>{{ $r->kind_label }}</td>
                <td>{{ $r->category?->name }}</td>
                <td>{{ \App\Support\Portal::LEVELS[$r->min_level] ?? $r->min_level }}{{ $r->min_level === 'member' ? 's (all)' : 's +' }}</td>
                <td>{!! $r->is_published ? '<span class="pill on">Published</span>' : '<span class="pill off">Draft</span>' !!}</td>
                <td class="actions">
                    <a class="btn btn-sm btn-green" href="{{ route('admin.resources.track', $r) }}">Track</a>
                    @if($r->file_path)<a class="btn btn-light btn-sm" href="{{ route('admin.resources.download', $r) }}">File</a>@endif
                    @allowed('resources.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.resources.edit', $r) }}">Edit</a>@endallowed
                    @allowed('resources.delete')@include('admin.partials.delete', ['action' => route('admin.resources.destroy', $r)])@endallowed
                </td>
            </tr>
        @empty <tr><td colspan="7" class="empty">No resources yet. Add a video, image, document or audio for cadres.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
