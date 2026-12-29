@extends('layouts.admin')
@section('title', $item->subject)
@section('actions')<a class="btn btn-light" href="{{ route('admin.suggestions.index') }}">← Suggestions</a>@endsection
@section('content')
<div class="form-grid">
    <div class="box">
        <p class="hint" style="margin-top:0">{{ $item->topic_label }} · from <b>{{ $item->cadre?->name ?? '—' }}</b>@if($item->cadre) ({{ $item->cadre->phone }}{{ $item->cadre->district ? ', '.$item->cadre->district : '' }})@endif · {{ $item->created_at->format('d M Y, H:i') }}</p>
        <div style="font-size:1.02rem;line-height:1.7">{!! nl2br(e($item->message)) !!}</div>
    </div>
    <div class="box">
        @allowed('suggestions.edit')
            <form method="post" action="{{ route('admin.suggestions.update', $item) }}">
                @csrf @method('PUT')
                <div class="field"><label>Status</label>
                    <select name="status">@foreach(\App\Support\Portal::SUGGESTION_STATUSES as $k => $v)<option value="{{ $k }}" @selected($item->status === $k)>{{ $v }}</option>@endforeach</select></div>
                <div class="field"><label>Reply to the cadre</label><textarea name="reply" rows="6" placeholder="The cadre sees this in their portal.">{{ old('reply', $item->reply) }}</textarea>
                    @if($item->replied_at)<div class="hint">Replied {{ $item->replied_at->diffForHumans() }}{{ $item->replier ? ' by '.$item->replier->name : '' }}</div>@endif</div>
                <button class="btn btn-red">Save</button>
            </form>
        @else
            <p><span class="state {{ $item->status }}">{{ $item->status_label }}</span></p>
            @if($item->reply)<p>{!! nl2br(e($item->reply)) !!}</p>@endif
        @endallowed
        @allowed('suggestions.delete')
            <div style="margin-top:16px">@include('admin.partials.delete', ['action' => route('admin.suggestions.destroy', $item)])</div>
        @endallowed
    </div>
</div>
@endsection
