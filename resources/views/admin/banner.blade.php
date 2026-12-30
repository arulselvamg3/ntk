@extends('layouts.admin')
@section('title', 'Home banner')
@section('content')
@php
    $v = fn ($k, $d = '') => old($k, $s['banner_'.$k] ?? $d);
    $video = $s['banner_video'] ?? null;
    $poster = $s['banner_poster'] ?? null;
@endphp
<style>
    .bn-pv { position: relative; aspect-ratio: 16/8; border-radius: 12px; overflow: hidden; background: #0b0909; box-shadow: 0 0 0 1px var(--line, #ddd); }
    .bn-pv video, .bn-pv img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transform: scale(var(--bz)); transform-origin: var(--bo); }
    .bn-pv::before { content: ""; position: absolute; inset: 0; z-index: 1; background: linear-gradient(90deg, rgba(11,9,9,calc(var(--bd) + .3)) 0%, rgba(11,9,9,var(--bd)) 38%, rgba(11,9,9,0) 66%), linear-gradient(180deg, transparent 70%, #0b0909); }
    .bn-pv .txt { position: absolute; left: 6%; top: 22%; z-index: 2; width: 42%; color: #fff; }
    .bn-pv .txt b { display: block; font-size: clamp(1rem, 2.2vw, 1.6rem); line-height: 1.15; margin-bottom: 8px; }
    .bn-pv .txt i { display: block; height: 8px; width: 80%; border-radius: 4px; background: rgba(255,255,255,.35); margin-bottom: 6px; }
    .bn-pv .txt s { display: block; margin-top: 12px; aspect-ratio: 16/10; width: 70%; border-radius: 8px; background: rgba(255,255,255,.16); box-shadow: 0 0 0 1px rgba(255,255,255,.3); }
    .bn-pv .none { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255,255,255,.6); z-index: 2; }
    .bn-phone { width: 150px; aspect-ratio: 9/18; border-radius: 18px; border: 6px solid #222; }
    .bn-phone video, .bn-phone img { transform: none; object-position: var(--bf) center; }
    .bn-phone::before { background: linear-gradient(180deg, rgba(11,9,9,.5), rgba(11,9,9,calc(var(--bd) + .2))); }
    .bn-row { display: flex; gap: 18px; align-items: flex-start; flex-wrap: wrap; }
    .bn-row > :first-child { flex: 1 1 360px; }
    .rng { display: flex; align-items: center; gap: 10px; } .rng input { flex: 1; } .rng output { min-width: 3.2em; font-weight: 700; }
</style>
<form method="post" action="{{ route('admin.banner.update') }}" enctype="multipart/form-data" data-banner>
    @csrf @method('PUT')
    <div class="form-grid">
        <div>
            <div class="box">
                <h2>Preview</h2>
                <p class="hint" style="margin-top:0">This is how the top of the home page will look. The grey shapes stand for the headline, the words and the video slider on the left.</p>
                <div class="bn-row">
                    <div>
                        <div class="bn-pv" data-pv style="--bz:{{ $v('zoom', 128) / 100 }};--bo:{{ $v('anchor', 'center top') }};--bf:{{ $v('focus_m', 70) }}%;--bd:{{ $v('dark', 55) / 100 }}">
                            @if($video)
                                <video src="{{ asset('storage/'.$video) }}" @if($poster) poster="{{ asset('storage/'.$poster) }}" @endif muted loop playsinline autoplay data-pv-video></video>
                            @else
                                <span class="none">No video yet</span>
                            @endif
                            <div class="txt"><b>Our schemes. Your future.</b><i></i><i style="width:60%"></i><s></s></div>
                        </div>
                        <p class="hint">Computer / laptop</p>
                    </div>
                    <div>
                        <div class="bn-pv bn-phone" data-pv style="--bz:1;--bo:center;--bf:{{ $v('focus_m', 70) }}%;--bd:{{ $v('dark', 55) / 100 }}">
                            @if($video)<video src="{{ asset('storage/'.$video) }}" muted loop playsinline autoplay></video>@endif
                        </div>
                        <p class="hint">Phone</p>
                    </div>
                </div>
            </div>

            <div class="box">
                <h2>Framing</h2>
                <p class="hint" style="margin-top:0">Zoom in to push a corner of the video out of the picture, for example a watermark. Zoom only applies on computers; phones show a narrow slice picked by "Phone focus".</p>
                <div class="row2">
                    <div class="field"><label>Zoom</label>
                        <div class="rng"><input type="range" name="zoom" min="100" max="150" value="{{ $v('zoom', 128) }}" data-k="bz" data-f="100"><output>{{ $v('zoom', 128) }}%</output></div>
                        @error('zoom')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label>Keep this part in view when zoomed</label>
                        <select name="anchor" data-k="bo">
                            @foreach(\App\Support\Banner::ANCHORS as $val => $label)<option value="{{ $val }}" @selected($v('anchor', 'center top') === $val)>{{ $label }}</option>@endforeach
                        </select></div>
                </div>
                <div class="row2">
                    <div class="field"><label>Phone focus (left ↔ right)</label>
                        <div class="rng"><input type="range" name="focus_m" min="0" max="100" value="{{ $v('focus_m', 70) }}" data-k="bf" data-u="%"><output>{{ $v('focus_m', 70) }}%</output></div></div>
                    <div class="field"><label>Darkness behind the words</label>
                        <div class="rng"><input type="range" name="dark" min="0" max="90" value="{{ $v('dark', 55) }}" data-k="bd" data-f="100"><output>{{ $v('dark', 55) }}%</output></div></div>
                </div>
            </div>
        </div>

        <div>
            <div class="box">
                <h2>Background video</h2>
                <label class="check"><input type="checkbox" name="on" value="1" @checked($v('on', '1') === '1')> Show the video on the home page</label>
                <div class="field" style="margin-top:12px"><label>{{ $video ? 'Replace the video' : 'Upload a video' }}</label>
                    <input type="file" name="video" accept="video/mp4,video/webm" data-video-input>
                    <p class="hint">MP4 or WebM, up to {{ $maxMb }} MB. Short (10–20 seconds) and without sound works best: it plays silently on a loop.</p>
                    @error('video')<div class="error">{{ $message }}</div>@enderror
                    @if($video)<label class="check" style="font-weight:400;margin-top:6px"><input type="checkbox" name="remove_video" value="1"> Remove the video (the banner goes back to the blurred featured picture)</label>@endif
                </div>
            </div>
            <div class="box">
                <h2>Cover picture</h2>
                <p class="hint" style="margin-top:0">Shown while the video loads, and instead of it for people who turn off motion or save mobile data.</p>
                @if($poster)<img class="preview" id="pv-poster" src="{{ asset('storage/'.$poster) }}" alt="">@else<img class="preview" id="pv-poster" alt="" hidden>@endif
                <input type="file" name="poster" accept="image/*" data-preview="pv-poster">
                @error('poster')<div class="error">{{ $message }}</div>@enderror
                @if($video)<button type="button" class="btn" style="margin-top:8px" data-grab>Use the current video frame</button>@endif
                @if($poster)<label class="check" style="font-weight:400;margin-top:6px"><input type="checkbox" name="remove_poster" value="1"> Remove the cover picture</label>@endif
            </div>
            @allowed('banner.edit')<button class="btn btn-red">Save banner</button>@else<span style="color:var(--muted)">View only — your role cannot change the banner.</span>@endallowed
        </div>
    </div>
</form>
<script>
(() => {
    const f = document.querySelector('[data-banner]'), boxes = f.querySelectorAll('[data-pv]');
    // move the sliders and the preview follows
    f.querySelectorAll('[data-k]').forEach(inp => {
        const sync = () => {
            const val = inp.dataset.f ? inp.value / inp.dataset.f : inp.value + (inp.dataset.u || '');
            boxes.forEach(b => { if (!(inp.dataset.k === 'bz' || inp.dataset.k === 'bo') || !b.classList.contains('bn-phone')) b.style.setProperty('--' + inp.dataset.k, val); });
            const o = inp.parentNode.querySelector('output'); if (o) o.textContent = inp.value + '%';
        };
        inp.addEventListener('input', sync);
    });
    // a newly chosen video shows in the preview straight away
    const vin = f.querySelector('[data-video-input]');
    vin.addEventListener('change', () => {
        const file = vin.files[0]; if (!file) return;
        const url = URL.createObjectURL(file);
        boxes.forEach(b => {
            let v = b.querySelector('video');
            if (!v) { v = document.createElement('video'); v.muted = v.loop = v.playsInline = v.autoplay = true; b.prepend(v); }
            b.querySelector('.none')?.remove();
            v.removeAttribute('poster'); v.src = url; v.play().catch(() => {});
        });
    });
    // cover picture from the frame on screen
    const grab = f.querySelector('[data-grab]');
    if (grab) grab.addEventListener('click', () => {
        const v = f.querySelector('[data-pv-video]');
        const c = document.createElement('canvas'); c.width = v.videoWidth; c.height = v.videoHeight;
        c.getContext('2d').drawImage(v, 0, 0);
        c.toBlob(b => {
            const dt = new DataTransfer(); dt.items.add(new File([b], 'cover.jpg', { type: 'image/jpeg' }));
            const inp = f.querySelector('[name=poster]'); inp.files = dt.files; inp.dispatchEvent(new Event('change', { bubbles: true }));
            const img = document.getElementById('pv-poster'); img.src = URL.createObjectURL(b); img.hidden = false;
        }, 'image/jpeg', .85);
    });
})();
</script>
@endsection
