@extends('layouts.admin')
@section('title', 'Announcements')
@section('actions')@allowed('announcements.create')<a class="btn btn-red" href="{{ route('admin.announcements.create') }}">+ Announcement</a>@endallowed @endsection
@section('content')
<div class="box">
    <p class="hint" style="margin-top:0">Shown to cadres at the top of their portal desk. Pin the important ones.</p>
    <table>
        <tr><th>Title</th><th>Resource</th><th>Date</th><th>Status</th><th></th></tr>
        @forelse($items as $a)
            <tr>
                <td>@if($a->is_pinned)📌 @endif<b>{{ $a->title }}</b>@if($a->body)<br><small>{{ \Illuminate\Support\Str::limit($a->body, 90) }}</small>@endif</td>
                <td>{{ $a->resource?->title ?? '—' }}</td>
                <td><small>{{ $a->created_at->format('d M Y') }}</small></td>
                <td>{!! $a->is_published ? '<span class="pill on">Published</span>' : '<span class="pill off">Draft</span>' !!}</td>
                <td class="actions">
                    @allowed('announcements.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.announcements.edit', $a) }}">Edit</a>@endallowed
                    @allowed('announcements.delete')@include('admin.partials.delete', ['action' => route('admin.announcements.destroy', $a)])@endallowed
                </td>
            </tr>
        @empty <tr><td colspan="5" class="empty">No announcements yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
