@extends('layouts.admin')
@section('title', 'CMS Pages')
@section('actions')@allowed('pages.create')<a class="btn btn-red" href="{{ route('admin.pages.create') }}">+ New page</a>@endallowed @endsection
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search pages…"><button class="btn btn-light">Search</button>@if(request('q'))<a class="btn btn-light" href="{{ url()->current() }}">Clear</a>@endif</form>
    <table>
        <tr><th>Title</th><th>URL</th><th>In menu</th><th>Status</th><th>Updated</th><th></th></tr>
        @forelse($items as $p)
            <tr><td><b>{{ $p->title }}</b></td><td><small>/p/{{ $p->slug }}</small></td>
                <td>{!! $p->show_in_menu ? '<span class="pill gold">Menu #'.$p->menu_order.'</span>' : '—' !!}</td>
                <td>{!! $p->is_published ? '<span class="pill on">Published</span>' : '<span class="pill off">Draft</span>' !!}</td>
                <td>{{ $p->updated_at->diffForHumans() }}</td>
                <td class="actions"><a class="btn btn-light btn-sm" href="{{ route('page', $p) }}" target="_blank">View</a>
                    @allowed('pages.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.pages.edit', $p) }}">Edit</a>@endallowed
                    @allowed('pages.delete')@include('admin.partials.delete', ['action' => route('admin.pages.destroy', $p)])@endallowed</td></tr>
        @empty <tr><td colspan="6" class="empty">No pages yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
