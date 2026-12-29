@extends('layouts.site')
@section('title', __('Facts & policy'))
@section('description', __('Our ideology, governance models and solutions — with facts and sources you can check yourself.'))

@section('content')
<section class="phead" style="--c:#0f8b8d">
    <div class="container rise">
        <h1>{{ __('Facts & policy') }}</h1>
        <p class="sub">{{ __('Our ideology, governance models and solutions — with facts and sources you can check yourself. Think, question, verify.') }}</p>
    </div>
</section>
<section class="section" style="padding-top:44px">
    <div class="container">
        <div class="filterbar">
            <div class="row">
                <nav class="seg" aria-label="{{ __('Type') }}">
                    <a href="{{ route('knowledge.index', request()->except(['type', 'page'])) }}" class="{{ !$type ? 'on' : '' }}">{{ __('All') }}</a>
                    @foreach(\App\Support\Portal::KB_TYPES as $k => [$label, $icon])
                        <a href="{{ route('knowledge.index', ['type' => $k] + request()->except(['type', 'page'])) }}" class="{{ $type === $k ? 'on' : '' }}">@icon($icon) {{ __($label) }}</a>
                    @endforeach
                </nav>
                <form class="search" role="search">
                    @icon('search')
                    @foreach(request()->only(['type', 'topic']) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search a claim or topic') }}" aria-label="{{ __('Search a claim or topic') }}">
                    <button class="btn btn-sm">{{ __('Search') }}</button>
                </form>
            </div>
            <div class="chips">
                <a href="{{ route('knowledge.index', request()->except(['topic', 'page'])) }}" class="chip {{ !$topic ? 'on' : '' }}"><span class="ic">@icon('shield')</span>{{ __('Every topic') }}</a>
                @foreach($topics as $t)
                    <a href="{{ route('knowledge.index', ['topic' => $t->slug] + request()->except(['topic', 'page'])) }}" class="chip {{ $topic?->id === $t->id ? 'on' : '' }}" style="--c: {{ $t->color }}"><span class="ic">@icon($t->icon)</span>{{ $t->tr('name') }}</a>
                @endforeach
            </div>
        </div>

        @if($items->count())
            <div class="kgrid">
                @foreach($items as $a)
                    <a class="kcard" href="{{ route('knowledge.show', $a) }}" style="--c: {{ $a->type === 'factcheck' ? $a->verdict_color : ($a->category?->color ?? '#0f8b8d') }}">
                        <span class="ktype">@icon($a->type_icon) {{ __($a->type_label) }}@if(!$a->is_public) · @icon('lock') {{ __('Cadres') }}@endif</span>
                        @if($a->type === 'factcheck')
                            <span class="verdict" style="--v: {{ $a->verdict_color }}">{{ __($a->verdict_label) }}</span>
                            <b>“{{ $a->tr('claim') ?: $a->tr('title') }}”</b>
                        @else
                            <b>{{ $a->tr('title') }}</b>
                        @endif
                        @if($a->tr('summary'))<p>{{ \Illuminate\Support\Str::limit($a->tr('summary'), 150) }}</p>@endif
                        <small>@if($a->category){{ $a->category->tr('name') }} · @endif{{ __('Checked') }} {{ ($a->reviewed_on ?? $a->updated_at)->format('d M Y') }}</small>
                    </a>
                @endforeach
            </div>
            {{ $items->links() }}
        @else
            <div class="empty">@icon('shield'){{ __('Nothing here yet.') }}</div>
        @endif
    </div>
</section>
@endsection
