@extends('layouts.admin')
@section('title', 'Albums')
@section('actions')@allowed('albums.create')<a class="btn btn-red" href="{{ route('admin.albums.create') }}">+ New album</a>@endallowed @endsection
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search albums…"><button class="btn btn-light">Search</button>@if(request('q'))<a class="btn btn-light" href="{{ url()->current() }}">Clear</a>@endif</form>
    <table>
        <tr><th>Title</th><th>Date</th><th>Photos</th><th>Status</th><th></th></tr>
        @forelse($items as $a)
            <tr><td><b>{{ $a->title }}</b></td><td>{{ $a->event_date?->format('d M Y') }}</td>
                <td><a href="{{ route('admin.gallery.index', ['album' => $a->id]) }}">{{ $a->images_count }} photos</a></td>
                <td>{!! $a->is_published ? '<span class="pill on">Published</span>' : '<span class="pill off">Hidden</span>' !!}</td>
                <td class="actions">@allowed('albums.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.albums.edit', $a) }}">Edit</a>@endallowed
                    @allowed('albums.delete')@include('admin.partials.delete', ['action' => route('admin.albums.destroy', $a), 'confirm' => 'Delete album? Photos stay in the gallery.'])@endallowed</td></tr>
        @empty <tr><td colspan="5" class="empty">No albums yet. Albums group gallery photos by event.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
