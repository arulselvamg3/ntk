<button class="reel" data-video="{{ $video->youtube_id }}" data-title="{{ $video->tr('title') }}">
    <div class="thumb" style="background-image:url('{{ $video->thumb_url }}')">
        <span class="tag {{ $video->type }}">{{ $video->type_label_tr }}</span>
        <span class="playbtn"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
    </div>
    <b>{{ $video->tr('title') }}</b>
    <small>
        @if($video->speaker){{ $video->speaker }}@endif
        @if($video->speaker && $video->recorded_on) · @endif
        @if($video->recorded_on){{ $video->recorded_on->translatedFormat('d M Y') }}@endif
    </small>
</button>
