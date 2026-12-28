@php($c = $scheme->category)
<article class="scard" data-reveal style="--c: {{ $c->color ?? '#e3241b' }}; --d: {{ $loop->index ?? 0 }}">
    <div class="media">
        @if($scheme->image_url)
            <img src="{{ $scheme->image_url }}" alt="" loading="lazy">
        @else
            <div class="art">@icon($c->icon ?? 'scroll')</div>
        @endif
        <div class="has">
            @if($scheme->video_url)<span class="v" title="{{ __('Has video') }}">@icon('play')</span>@endif
            @if($scheme->audio)<span title="{{ __('Has audio') }}">@icon('listen')</span>@endif
            @if($scheme->document)<span title="{{ __('Has document') }}">@icon('download')</span>@endif
        </div>
    </div>
    <div class="body">
        @if($c)<span class="cat">@icon($c->icon) {{ $c->tr('name') }}</span>@endif
        <h3><a href="{{ route('schemes.show', $scheme) }}">{{ $scheme->tr('title') }}</a></h3>
        <p>{{ \Illuminate\Support\Str::limit($scheme->tr('summary'), 120) }}</p>
        @if(count($scheme->audiences))
            <div class="who">
                @foreach(array_slice($scheme->audiences, 0, 3) as $a)<span>@icon(\App\Support\Audience::icon($a)) {{ \App\Support\Audience::label($a) }}</span>@endforeach
            </div>
        @endif
    </div>
</article>
