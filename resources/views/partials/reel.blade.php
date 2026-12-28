{{-- Video card: the picture plays the video straight away, the title opens the video's own page (description + solutions). --}}
<article class="reel">
    <button type="button" class="thumb" style="background-image:url('{{ $video->thumb_url }}')" data-video="{{ $video->youtube_id }}" data-title="{{ $video->tr('title') }}" aria-label="{{ __('Play video') }}: {{ $video->tr('title') }}">
        <span class="tag {{ $video->type }}">{{ $video->type_label_tr }}</span>
        <span class="playbtn"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
    </button>
    <a class="reel-title" href="{{ route('videos.show', $video) }}">{{ $video->tr('title') }}</a>
    <small>
        @if($video->speaker){{ $video->speaker }}@endif
        @if($video->speaker && $video->recorded_on) · @endif
        @if($video->recorded_on){{ $video->recorded_on->translatedFormat('d M Y') }}@endif
    </small>
    <a class="reel-more" href="{{ route('videos.show', $video) }}">{{ __('Read about this video') }} @icon('arrow')</a>
</article>
