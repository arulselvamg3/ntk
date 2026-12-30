@extends('layouts.admin')
@section('title', 'Forum boards')
@section('actions')@allowed('boards.create')<a class="btn btn-red" href="{{ route('admin.boards.create') }}">+ Board</a>@endallowed @endsection
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search boards…"><button class="btn btn-light">Search</button>@if(request('q'))<a class="btn btn-light" href="{{ url()->current() }}">Clear</a>@endif</form>
    <table>
        <tr><th>Order</th><th>Board</th><th>Asks for a link</th><th>Who can post</th><th>Discussions</th><th></th></tr>
        @forelse($items as $b)
            <tr>
                <td>{{ $b->sort_order }}</td>
                <td>@icon($b->icon) <b>{{ $b->name }}</b> @if($b->name_ta)<small>· {{ $b->name_ta }}</small>@endif<br><small>{{ $b->description }}</small></td>
                <td>{{ $b->wants_link ? 'Yes' : 'No' }}</td>
                <td>{{ $b->is_official ? 'IT Wing (Daily Updates)' : ($b->is_locked ? 'Moderators only' : 'Every cadre') }}</td>
                <td>{{ $b->threads_count }}</td>
                <td class="actions">
                    @allowed('boards.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.boards.edit', $b) }}">Edit</a>@endallowed
                    @allowed('boards.delete')@include('admin.partials.delete', ['action' => route('admin.boards.destroy', $b)])@endallowed
                </td>
            </tr>
        @empty <tr><td colspan="6" class="empty">No boards yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
