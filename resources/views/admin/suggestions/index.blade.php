@extends('layouts.admin')
@section('title', 'Suggestions & feedback')
@section('content')
<div class="tabs">
    <a href="{{ route('admin.suggestions.index', request()->except(['status', 'page'])) }}" class="{{ !request('status') ? 'on' : '' }}">All <em>{{ $counts->sum() }}</em></a>
    @foreach(\App\Support\Portal::SUGGESTION_STATUSES as $k => $v)
        <a href="{{ route('admin.suggestions.index', ['status' => $k] + request()->except(['status', 'page'])) }}" class="{{ request('status') === $k ? 'on' : '' }}">{{ $v }} <em>{{ $counts[$k] ?? 0 }}</em></a>
    @endforeach
</div>
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <select name="topic" onchange="this.form.submit()"><option value="">All topics</option>
            @foreach(\App\Support\Portal::SUGGESTION_TOPICS as $k => $v)<option value="{{ $k }}" @selected(request('topic') === $k)>{{ $v }}</option>@endforeach</select>
    </form>
    <table>
        <tr><th>Suggestion</th><th>Topic</th><th>From</th><th>Date</th><th>Status</th><th></th></tr>
        @forelse($items as $s)
            <tr>
                <td><b>{{ $s->subject }}</b><br><small>{{ \Illuminate\Support\Str::limit($s->message, 100) }}</small></td>
                <td>{{ $s->topic_label }}</td>
                <td>{{ $s->cadre?->name ?? '—' }}@if($s->cadre?->district)<br><small>{{ $s->cadre->district }}</small>@endif</td>
                <td><small>{{ $s->created_at->format('d M Y') }}</small></td>
                <td><span class="state {{ $s->status }}">{{ $s->status_label }}</span></td>
                <td class="actions"><a class="btn btn-light btn-sm" href="{{ route('admin.suggestions.show', $s) }}">Open</a></td>
            </tr>
        @empty <tr><td colspan="6" class="empty">No suggestions yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
