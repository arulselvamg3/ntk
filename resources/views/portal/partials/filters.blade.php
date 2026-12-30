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
<form class="lfilter {{ count($fields) > 1 ? 'many' : '' }}" method="get" role="search">
    @foreach(request()->only($keep) as $k => $v)@if(filled($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
    <div class="lf-row">
        <label class="lf-q">@icon('search')<span class="sr-only">{{ __('Search') }}</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder ?? __('Search') }}"></label>
        @if($fields)
            <button type="button" class="lf-toggle {{ $used ? 'on' : '' }}" aria-expanded="{{ $used ? 'true' : 'false' }}" data-lf-toggle>
                @icon('gear') <span>{{ __('Filters') }}</span>@if($used) <em>{{ $used }}</em>@endif</button>
            <div class="lf-more" @unless($used) hidden @endunless>
                @if(in_array('who', $fields))
                    <label class="lf-f" title="{{ __('Cadre name') }}">@icon('user')<span class="sr-only">{{ __('Cadre name') }}</span>
                        <input type="text" name="who" value="{{ request('who') }}" placeholder="{{ __('Cadre name') }}"></label>
                @endif
                @if(in_array('channel', $fields))
                    <label class="lf-f {{ request('channel') ? 'set' : '' }}" title="{{ __('Channel') }}">@icon('play')<span class="sr-only">{{ __('Channel') }}</span>
                        <select name="channel" data-lf-auto><option value="">{{ __('Any channel') }}</option>
                        @foreach(\App\Support\ListFilter::CHANNELS as $k => [$label])<option value="{{ $k }}" @selected(request('channel') === $k)>{{ $label }}</option>@endforeach</select></label>
                @endif
                @if(in_array('district', $fields))
                    <label class="lf-f {{ request('district') ? 'set' : '' }}" title="{{ __('District') }}">@icon('pin')<span class="sr-only">{{ __('District') }}</span>
                        <select name="district" data-lf-auto><option value="">{{ __('Every district') }}</option>
                        @foreach(\App\Support\Portal::districts() as $d)<option value="{{ $d }}" @selected(request('district') === $d)>{{ __($d) }}</option>@endforeach</select></label>
                @endif
                @if(in_array('from', $fields))
                    <div class="lf-f lf-dates {{ request('from') || request('to') ? 'set' : '' }}">@icon('calendar')
                        <label><span class="sr-only">{{ __('From date') }}</span><input type="date" name="from" value="{{ request('from') }}" max="{{ today()->toDateString() }}" title="{{ __('From date') }}"></label>
                        <b aria-hidden="true">–</b>
                        <label><span class="sr-only">{{ __('To date') }}</span><input type="date" name="to" value="{{ request('to') }}" max="{{ today()->toDateString() }}" title="{{ __('To date') }}"></label>
                    </div>
                @endif
            </div>
        @endif
        <button class="btn btn-sm lf-go">@icon('search') <span>{{ __('Search') }}</span></button>
        @if($any)<a class="lf-clear" href="{{ url()->current() }}{{ request()->only($keep) ? '?'.http_build_query(array_filter(request()->only($keep))) : '' }}" title="{{ __('Clear') }}">@icon('close') <span>{{ __('Clear') }}</span></a>@endif
    </div>
</form>
