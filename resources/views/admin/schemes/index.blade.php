@extends('layouts.admin')
@section('title', 'Schemes')
@section('actions')@allowed('schemes.create')<a class="btn btn-red" href="{{ route('admin.schemes.create') }}">+ Add scheme</a>@endallowed @endsection
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search schemes…"><button class="btn btn-light">Search</button></form>
    <table>
        <tr><th></th><th>Title</th><th>Category</th><th>Video</th><th>Status</th><th>Order</th><th></th></tr>
        @forelse($items as $s)
            <tr>
                <td>@if($s->image_url)<img class="thumb" src="{{ $s->image_url }}" alt="">@else<span class="thumb"></span>@endif</td>
                <td><b>{{ $s->title }}</b>@if($s->title_ta)<br><small>{{ $s->title_ta }}</small>@endif</td>
                <td>{{ $s->category->name ?? '—' }}</td>
                <td>{!! $s->video_url ? '<span class="pill on">▶ Yes</span>' : '<span class="pill">No</span>' !!}</td>
                <td>{!! $s->is_published ? '<span class="pill on">Published</span>' : '<span class="pill off">Draft</span>' !!} @if($s->is_featured)<span class="pill gold">★ Featured</span>@endif</td>
                <td>{{ $s->sort_order }}</td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="{{ route('schemes.show', $s) }}" target="_blank">View</a>
                    @allowed('schemes.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.schemes.edit', $s) }}">Edit</a>@endallowed
                    @allowed('schemes.delete')@include('admin.partials.delete', ['action' => route('admin.schemes.destroy', $s)])@endallowed
                </td>
            </tr>
        @empty <tr><td colspan="7" class="empty">No schemes yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
