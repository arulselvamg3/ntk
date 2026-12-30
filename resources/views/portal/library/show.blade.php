@extends('layouts.portal')
@section('title', $item->tr('title'))
@section('heading', $item->tr('title'))

@section('portal')
<a class="crumb dark" href="{{ route('portal.library.calendar', ['month' => $item->day->format('Y-m'), 'day' => $item->day->toDateString()]) }}#day">@icon('back') {{ __('Videos & files') }}</a>
<div class="detail">
    <div>
        @if($item->youtube_embed)
            <div class="player embed"><iframe src="{{ $item->youtube_embed }}" title="{{ $item->tr('title') }}" allow="accelerometer; encrypted-media; picture-in-picture; fullscreen" loading="lazy"></iframe></div>
        @elseif($item->thumb_url)
            <img class="rhero" src="{{ $item->thumb_url }}" alt="">
        @endif

        @php($pct = $cadreTotal ? min(100, round($item->cadres_count / $cadreTotal * 100)) : 0)
        <section class="task" id="steps" data-shared-url="{{ route('portal.library.shared', $item) }}" data-token="{{ csrf_token() }}" data-link="{{ $item->external_url }}" data-title="{{ $item->tr('title') }}">
            <div class="task-head">
                <h2>{{ __('Your 3 steps') }}</h2>
                <div class="took">
                    <span><b>{{ $item->cadres_count }}</b> / {{ $cadreTotal }} {{ __('cadres took part') }}</span>
                    <span>{!! trans_choice(':count post made|:count posts made', $item->posts_count, ['count' => '<b>'.$item->posts_count.'</b>']) !!}</span>
                </div>
                <span class="bar" role="img" aria-label="{{ $pct }}%"><i style="width: {{ $pct }}%"></i></span>
            </div>

            {{-- 1. Watch / get it --}}
            <div class="step {{ !empty($done['open']) ? 'done' : '' }}" data-step="open">
                <span class="n"><span>1</span>@icon('check')</span>
                <div class="sbody">
                    <b>{{ $item->kind === 'video' ? __('Watch it') : __('Open it') }}</b>
                    <small>{{ $item->external_url ? __('Open the link and watch it fully. Like and comment there too.') : __('Download it to your phone.') }}@if($item->external_url && ($item->download_url || $item->file_path)) {{ __('Download the original to make your reel.') }}@endif</small>
                    <div class="row-btns">
                        @if($item->external_url)
                            <a class="btn btn-sm" href="{{ route('portal.library.go', $item) }}" target="_blank" rel="noopener" data-mark="open">@icon('external') {{ __('Open the video') }}</a>
                        @endif
                        @if($item->download_url)
                            <a class="btn btn-sm btn-green" href="{{ route('portal.library.original', $item) }}" target="_blank" rel="noopener" data-mark="open">@icon('download') {{ __('Download original') }}</a>
                        @endif
                        @if($item->file_path)
                            <a class="btn btn-sm {{ $item->external_url || $item->download_url ? 'btn-line' : '' }}" href="{{ route('portal.library.download', $item) }}" data-mark="open">@icon('download') {{ __('Download') }} @if($item->size_label)<small>({{ $item->size_label }})</small>@endif</a>
                        @elseif(! $item->download_url && $item->external_url)
                            @if(\App\Support\VideoSave::supports($item->external_url))
                                <a class="btn btn-sm btn-green" href="{{ route('portal.library.save', $item) }}" data-mark="open" data-busy="{{ __('Getting the file…') }}">@icon('download') {{ __('Download') }}</a>
                            @else
                                <button type="button" class="btn btn-sm btn-line" data-toggle-note="dl-note-{{ $item->id }}">@icon('download') {{ __('Download') }}</button>
                            @endif
                        @endif
                    </div>
                    @error('download')<p class="dl-note bad">{{ $message }}</p>@enderror
                    @if(! $item->file_path && ! $item->download_url && $item->external_url && ! \App\Support\VideoSave::supports($item->external_url))
                        <p class="dl-note" id="dl-note-{{ $item->id }}" hidden>@icon('info') {{ __(':site does not allow downloads from other websites. The IT Wing will add the original file here soon. Until then, tap "Open the video" and use the app\'s own Save or Download.', ['site' => \App\Support\Portal::platform($item->external_url)[0] ?? 'YouTube']) }}</p>
                    @endif
                </div>
            </div>

            {{-- 2. Share --}}
            @if($item->external_url)
                <div class="step {{ !empty($done['share']) ? 'done' : '' }}" data-step="share">
                    <span class="n"><span>2</span>@icon('check')</span>
                    <div class="sbody">
                        <b>{{ __('Share it') }}</b>
                        <small>{{ __('Send it to your groups and post it on your pages.') }}</small>
                        <div class="sharebtns">
                            @foreach(['whatsapp', 'facebook', 'x', 'telegram'] as $p)
                                @php([$pl, $pi] = \App\Models\ResourceAction::PLATFORMS[$p])
                                <a class="sbtn {{ $p }}" href="{{ route('portal.library.share', [$item, $p]) }}" target="_blank" rel="noopener" data-mark="share">@icon($pi) {{ $pl }}</a>
                            @endforeach
                            <button class="sbtn" type="button" data-local-share="copy">@icon('share') <span>{{ __('Copy link') }}</span></button>
                            <button class="sbtn" type="button" data-local-share="phone" hidden>@icon('share') {{ __('Other apps') }}</button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- 3. Make your own and add the link --}}
            <div class="step {{ !empty($done['post']) ? 'done' : '' }}" data-step="post">
                <span class="n"><span>{{ $item->external_url ? 3 : 2 }}</span>@icon('check')</span>
                <div class="sbody">
                    <b>{{ __('Make your reel or post, then add the link') }}</b>
                    <small>{{ __('Use this video in your own style. Keep the facts the same. Paste the link of what you published.') }}</small>
                    @php($rows = max(1, count(old('links', [[]]))))
                    <form class="addlinks" method="post" action="{{ route('portal.library.post', $item) }}" data-addlinks>
                        @csrf
                        <div class="al-rows">
                            @for($i = 0; $i < $rows; $i++)
                                <div class="addlink" data-row>
                                    <input type="url" name="links[{{ $i }}][url]" value="{{ old("links.$i.url") }}" {{ $i === 0 ? 'required' : '' }} placeholder="https://www.instagram.com/reel/…" aria-label="{{ __('Link to what you published') }}">
                                    <input type="text" name="links[{{ $i }}][caption]" value="{{ old("links.$i.caption") }}" maxlength="500" placeholder="{{ __('A line about it (optional)') }}" aria-label="{{ __('A line about it (optional)') }}">
                                    <button type="button" class="al-del" data-del aria-label="{{ __('Remove') }}" @if($rows === 1) hidden @endif>@icon('close')</button>
                                </div>
                                @error("links.$i.url")<div class="error">{{ $message }}</div>@enderror
                            @endfor
                        </div>
                        <div class="al-acts">
                            <button type="button" class="btn btn-sm btn-line" data-add>@icon('plus') {{ __('Add another link') }}</button>
                            <button class="btn btn-sm btn-green">@icon('upload') {{ __('Add to Feed') }}</button>
                        </div>
                    </form>
                    @error('links')<div class="error">{{ $message }}</div>@enderror
                    @if($mine->count())
                        <div class="mylinks">@foreach($mine as $t)<a href="{{ $t->link_url }}" target="_blank" rel="noopener nofollow">@icon($t->platform[1] ?? 'external') {{ $t->platform[0] ?? __('Open link') }} <small>{{ $t->created_at->diffForHumans() }}</small></a>@endforeach</div>
                    @endif
                </div>
            </div>
        </section>

        @if($item->tr('description'))<div class="prose">{!! nl2br(e($item->tr('description'))) !!}</div>@endif

        @if($item->tr('usage_notes'))
            <h2 class="h-sec">@icon('info') {{ __('How to use it') }}</h2>
            <ul class="benefits">@foreach($item->trLines('usage_notes') as $line)<li><span class="tick">@icon('check')</span>{{ $line }}</li>@endforeach</ul>
        @endif

        @if($item->source_list)
            <h2 class="h-sec">@icon('shield') {{ __('Sources') }}</h2>
            @include('portal.partials.sources', ['sources' => $item->source_list])
        @endif
    </div>
    <aside class="aside">
        <div class="panel">
            <h3>@icon($item->kind_icon) {{ __($item->kind_label) }}</h3>
            <dl class="meta">
                @if($item->category)<dt>{{ __('Topic') }}</dt><dd>{{ $item->category->tr('name') }}</dd>@endif
                @if($item->file_name)<dt>{{ __('File') }}</dt><dd class="break">{{ $item->file_name }}</dd>@endif
                <dt>{{ __('Date') }}</dt><dd>{{ $item->day->translatedFormat('j M Y') }}</dd>
            </dl>
        </div>
        @if($shared->count())
            <div class="panel">
                <h3>@icon('film') {{ __('Made with this') }} <small class="muted">({{ $item->posts_count }})</small></h3>
                <div class="mini">@foreach($shared as $t)<a href="{{ $t->link_url ?: route('portal.forum.thread', $t) }}" @if($t->link_url) target="_blank" rel="noopener nofollow" @endif><span class="ic">@icon($t->platform[1] ?? 'chat')</span><span>{{ $t->cadre?->name }}<small class="muted" style="display:block">{{ \Illuminate\Support\Str::limit($t->title, 60) }}</small></span></a>@endforeach</div>
                <a class="more" href="{{ route('portal.feed', ['video' => $item->slug]) }}">{{ __('See all in the Feed') }} @icon('arrow')</a>
            </div>
        @endif
        @if($related->count())
            <div class="panel">
                <h3>@icon('folder') {{ __('More on this topic') }}</h3>
                <div class="mini">@foreach($related as $r)<a href="{{ route('portal.library.show', $r) }}"><span class="ic" style="--c:#0f8b8d">@icon($r->kind_icon)</span><span>{{ $r->tr('title') }}</span></a>@endforeach</div>
            </div>
        @endif
    </aside>
</div>
@push('scripts')
<script>
(() => {
    const box = document.getElementById('steps');
    if (!box) return;
    const tick = (step) => box.querySelector('[data-step="' + step + '"]')?.classList.add('done');
    box.querySelectorAll('[data-mark]').forEach((a) => a.addEventListener('click', () => setTimeout(() => tick(a.dataset.mark), 400)));
    const log = (platform) => fetch(box.dataset.sharedUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': box.dataset.token, 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ platform }) }).then(() => tick('share')).catch(() => {});
    const copy = box.querySelector('[data-local-share="copy"]');
    copy?.addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(box.dataset.link); } catch (e) { prompt('{{ __('Copy this link') }}', box.dataset.link); }
        copy.querySelector('span').textContent = '{{ __('Copied!') }}'; log('copy');
    });
    // Step 3: add more link rows (up to 10)
    const al = box.querySelector('[data-addlinks]');
    if (al) {
        const rowsBox = al.querySelector('.al-rows'), addBtn = al.querySelector('[data-add]');
        const renumber = () => {
            const rows = rowsBox.querySelectorAll('[data-row]');
            rows.forEach((r, i) => {
                r.querySelectorAll('input').forEach((inp) => { inp.name = inp.name.replace(/links\[\d+\]/, 'links[' + i + ']'); });
                r.querySelector('input[type=url]').required = i === 0;
                r.querySelector('[data-del]').hidden = rows.length === 1;
            });
            addBtn.hidden = rows.length >= 10;
        };
        addBtn.addEventListener('click', () => {
            const row = rowsBox.querySelector('[data-row]').cloneNode(true);
            row.querySelectorAll('input').forEach((inp) => { inp.value = ''; });
            rowsBox.appendChild(row); renumber(); row.querySelector('input[type=url]').focus();
        });
        rowsBox.addEventListener('click', (e) => { const d = e.target.closest('[data-del]'); if (d) { d.closest('[data-row]').remove(); renumber(); } });
        renumber();
    }
    const phone = box.querySelector('[data-local-share="phone"]');
    if (phone && navigator.share) {
        phone.hidden = false;
        phone.addEventListener('click', () => navigator.share({ title: box.dataset.title, url: box.dataset.link }).then(() => log('phone')).catch(() => {}));
    }
})();
</script>
@endpush
@endsection
