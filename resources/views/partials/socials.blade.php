<div class="socials">
    @foreach(['facebook', 'twitter', 'instagram', 'youtube'] as $net)
        @if(!empty($site[$net]))
            <a href="{{ $site[$net] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($net) }}">@icon($net)</a>
        @endif
    @endforeach
</div>
