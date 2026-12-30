@extends('layouts.portal')
@section('title', __('Suggestions'))
@section('heading', __('Suggestions & feedback'))
@section('sub', __('Ideas for content, policy, this portal or the organisation. The IT Wing reads every one and replies here.'))

@section('portal')
<div class="pgrid">
    <form class="form" method="post" action="{{ route('portal.suggestions.store') }}">
        @csrf
        <h2>{{ __('Send a suggestion') }}</h2>
        <div class="field"><label for="topic">{{ __('About') }}</label>
            <select id="topic" name="topic">@foreach(\App\Support\Portal::SUGGESTION_TOPICS as $k => $v)<option value="{{ $k }}" @selected(old('topic') === $k)>{{ __($v) }}</option>@endforeach</select></div>
        <div class="field"><label for="subject">{{ __('In one line') }} *</label>
            <input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="160">
            @error('subject')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label for="message">{{ __('Your suggestion') }} *</label>
            <textarea id="message" name="message" rows="6" required minlength="10" maxlength="4000">{{ old('message') }}</textarea>
            @error('message')<div class="error">{{ $message }}</div>@enderror</div>
        <button class="btn btn-gold" style="width:100%">@icon('bulb') {{ __('Send') }}</button>
    </form>
    <div>
        <h2 class="h-sec" style="margin-top:0">@icon('clock') {{ __('What I sent') }}</h2>
        @include('portal.partials.filters', ['fields' => ['from'], 'placeholder' => __('Search my suggestions')])
        @forelse($items as $s)
            <article class="sugg">
                <div class="nhead"><b>{{ $s->subject }}</b><span class="state {{ $s->status }}">{{ __($s->status_label) }}</span></div>
                <small class="muted">{{ __($s->topic_label) }} · {{ $s->created_at->format('d M Y') }}</small>
                <p>{!! nl2br(e($s->message)) !!}</p>
                @if($s->reply)<blockquote><b>@icon('mic') {{ __('IT Wing reply') }}</b>{!! nl2br(e($s->reply)) !!}</blockquote>@endif
            </article>
        @empty
            <div class="empty">@icon('bulb'){{ __('You have not sent a suggestion yet.') }}</div>
        @endforelse
        {{ $items->links() }}
    </div>
</div>
@endsection
