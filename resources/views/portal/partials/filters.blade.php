{{--
    One filter bar for every portal list.
    params: $fields (any of: who, channel, district, from), $placeholder (search box), $keep (query keys to carry over, e.g. ['show', 'video'])
--}}
@php
    $fields = $fields ?? [];
    $keep = $keep ?? [];
    $used = \App\Support\ListFilter::active(request(), array_merge(['who', 'channel', 'district', 'from', 'to'], []));
    $any = $used || filled(request('q'));
@endphp
<form class="lfilter" method="get" role="search">
    @foreach(request()->only($keep) as $k => $v)@if(filled($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
    <div class="lf-row">
        <label class="lf-q">@icon('search')<span class="sr-only">{{ __('Search') }}</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder ?? __('Search') }}"></label>
        @if($fields)
            <button type="button" class="btn btn-sm btn-line lf-toggle {{ $used ? 'on' : '' }}" aria-expanded="{{ $used ? 'true' : 'false' }}" data-lf-toggle>
                @icon('gear') {{ __('Filters') }}@if($used) <em>{{ $used }}</em>@endif</button>
        @endif
        <button class="btn btn-sm">{{ __('Search') }}</button>
        @if($any)<a class="lf-clear" href="{{ url()->current() }}{{ request()->only($keep) ? '?'.http_build_query(array_filter(request()->only($keep))) : '' }}">@icon('close') {{ __('Clear') }}</a>@endif
    </div>
    @if($fields)
        <div class="lf-more" @unless($used) hidden @endunless>
            @if(in_array('who', $fields))
                <label><span>{{ __('Cadre name') }}</span><input type="text" name="who" value="{{ request('who') }}" placeholder="{{ __('Any cadre') }}"></label>
            @endif
            @if(in_array('channel', $fields))
                <label><span>{{ __('Channel') }}</span><select name="channel"><option value="">{{ __('Any channel') }}</option>
                    @foreach(\App\Support\ListFilter::CHANNELS as $k => [$label])<option value="{{ $k }}" @selected(request('channel') === $k)>{{ $label }}</option>@endforeach</select></label>
            @endif
            @if(in_array('district', $fields))
                <label><span>{{ __('District') }}</span><select name="district"><option value="">{{ __('Every district') }}</option>
                    @foreach(\App\Support\Portal::districts() as $d)<option value="{{ $d }}" @selected(request('district') === $d)>{{ __($d) }}</option>@endforeach</select></label>
            @endif
            @if(in_array('from', $fields))
                <label><span>{{ __('From date') }}</span><input type="date" name="from" value="{{ request('from') }}"></label>
                <label><span>{{ __('To date') }}</span><input type="date" name="to" value="{{ request('to') }}"></label>
            @endif
        </div>
    @endif
</form>
