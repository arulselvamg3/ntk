@extends('layouts.admin')
@section('title', 'Official daily updates')
@section('actions')@allowed('updates.create')<a class="btn btn-red" href="{{ route('admin.updates.create') }}">+ Post today’s update</a>@endallowed @endsection
@section('content')
<div class="box">
    <p class="hint" style="margin-top:0">Official posts from the IT Wing. Cadres see them under <b>Portal → Updates</b> and on their desk, and discuss them in threaded comments. Moderate comments in <a href="{{ route('admin.forum.index') }}">Forum</a>.</p>
    <table>
        <tr><th></th><th>Update</th><th>Posted</th><th>Comments</th><th>State</th><th></th></tr>
        @forelse($items as $u)
            <tr>
                <td>@if($u->image_url)<img class="thumb" src="{{ $u->image_url }}" alt="">@endif</td>
                <td><b>{{ $u->title }}</b><br><small>{{ \Illuminate\Support\Str::limit($u->body, 110) }}</small></td>
                <td><small>{{ $u->created_at->format('d M Y, H:i') }}<br>{{ $u->user?->name }}</small></td>
                <td>{{ $u->reply_count }}</td>
                <td>@if($u->is_pinned)<span class="pill gold">Pinned</span> @endif @if($u->is_locked)<span class="pill">Comments closed</span> @endif @if($u->is_hidden)<span class="pill off">Hidden</span>@endif</td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="{{ route('admin.forum.show', $u) }}">Comments</a>
                    @allowed('updates.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.updates.edit', $u) }}">Edit</a>@endallowed
                    @allowed('updates.delete')@include('admin.partials.delete', ['action' => route('admin.updates.destroy', $u), 'confirm' => 'Delete this update and all its comments?'])@endallowed
                </td>
            </tr>
        @empty <tr><td colspan="6" class="empty">No updates yet. Post the first daily update.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
