@extends('layouts.admin')
@section('title', 'Leaders & Coordinators')
@section('actions')@allowed('leaders.create')<a class="btn btn-red" href="{{ route('admin.leaders.create') }}">+ Add leader</a>@endallowed @endsection
@section('content')
<div class="box">
    <p style="color:var(--muted);margin-top:0">The leader with the lowest order number is featured at the top of the Leadership page and on the home page hero.</p>
    <form class="filters" style="margin-bottom:14px"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search leaders…"><button class="btn btn-light">Search</button>@if(request('q'))<a class="btn btn-light" href="{{ url()->current() }}">Clear</a>@endif</form>
    <table>
        <tr><th></th><th>Name</th><th>Designation</th><th>Region</th><th>Order</th><th>Status</th><th></th></tr>
        @forelse($items as $l)
            <tr><td>@if($l->photo_url)<img class="thumb" style="width:42px;border-radius:50%" src="{{ $l->photo_url }}" alt="">@else<span class="thumb" style="width:42px;border-radius:50%"></span>@endif</td>
                <td><b>{{ $l->name }}</b>@if($l->name_ta)<br><small>{{ $l->name_ta }}</small>@endif</td><td>{{ $l->designation }}</td><td>{{ $l->region }}</td><td>{{ $l->sort_order }}</td>
                <td>{!! $l->is_published ? '<span class="pill on">Shown</span>' : '<span class="pill off">Hidden</span>' !!}</td>
                <td class="actions">@allowed('leaders.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.leaders.edit', $l) }}">Edit</a>@endallowed
                    @allowed('leaders.delete')@include('admin.partials.delete', ['action' => route('admin.leaders.destroy', $l)])@endallowed</td></tr>
        @empty <tr><td colspan="7" class="empty">No leaders yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
