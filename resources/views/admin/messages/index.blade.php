@extends('layouts.admin')
@section('title', 'Messages & Join Requests')
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        <select name="type" onchange="this.form.submit()"><option value="">All</option><option value="join" @selected(request('type') === 'join')>Join requests</option><option value="contact" @selected(request('type') === 'contact')>Contact messages</option></select>
    </form>
    <table>
        <tr><th>Type</th><th>Name</th><th>Phone</th><th>Email</th><th>District</th><th>Received</th><th></th></tr>
        @forelse($items as $m)
            <tr><td><span class="pill {{ $m->type === 'join' ? 'gold' : '' }}">{{ $m->type === 'join' ? 'Join' : 'Contact' }}</span></td>
                <td>{!! $m->is_read ? e($m->name) : '<b>● '.e($m->name).'</b>' !!}</td><td>{{ $m->phone }}</td><td>{{ $m->email }}</td><td>{{ $m->district }}</td>
                <td>{{ $m->created_at->format('d M Y, H:i') }}</td>
                <td class="actions"><a class="btn btn-light btn-sm" href="{{ route('admin.messages.show', $m) }}">Open</a>
                    @allowed('messages.delete')@include('admin.partials.delete', ['action' => route('admin.messages.destroy', $m)])@endallowed</td></tr>
        @empty <tr><td colspan="7" class="empty">No messages yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
