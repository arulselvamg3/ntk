{{-- params: $sources = [['label' => …, 'url' => …|null], …] --}}
<ol class="sources">
    @foreach($sources as $s)
        <li>@if($s['url'])<a href="{{ $s['url'] }}" target="_blank" rel="noopener nofollow">{{ $s['label'] }} @icon('external')</a>@else{{ $s['label'] }}@endif</li>
    @endforeach
</ol>
