@extends('layouts.admin')
@section('title', 'Site Settings')
@section('content')
@php($v = fn ($k) => old($k, $s[$k] ?? ''))
<form method="post" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="form-grid">
        <div>
            <div class="box">
                <h2>Identity</h2>
                <div class="row2">
                    <div class="field"><label>Party name (Tamil)</label><input type="text" name="site_name_ta" value="{{ $v('site_name_ta') }}"></div>
                    <div class="field"><label>Party name (English)</label><input type="text" name="site_name" value="{{ $v('site_name') }}"></div>
                </div>
                <div class="row2">
                    <div class="field"><label>Tagline (Tamil)</label><input type="text" name="tagline_ta" value="{{ $v('tagline_ta') }}"></div>
                    <div class="field"><label>Tagline (English)</label><input type="text" name="tagline" value="{{ $v('tagline') }}"></div>
                </div>
            </div>
            <div class="box">
                <h2>Home page headline</h2>
                <p class="hint" style="margin-top:0">Leave empty to use the built-in headline. Use &lt;br&gt; for a new line and &lt;span class="grad-text"&gt;…&lt;/span&gt; for gold-red colour.</p>
                <div class="row2">
                    <div class="field"><label>Headline (Tamil)</label><input type="text" name="hero_title_ta" value="{{ $v('hero_title_ta') }}"></div>
                    <div class="field"><label>Headline (English)</label><input type="text" name="hero_title" value="{{ $v('hero_title') }}"></div>
                </div>
                <div class="row2">
                    <div class="field"><label>Sub-headline (Tamil)</label><textarea name="hero_subtitle_ta" rows="3">{{ $v('hero_subtitle_ta') }}</textarea></div>
                    <div class="field"><label>Sub-headline (English)</label><textarea name="hero_subtitle" rows="3">{{ $v('hero_subtitle') }}</textarea></div>
                </div>
                <div class="row2">
                    <div class="field"><label>About, in footer (Tamil)</label><textarea name="about_short_ta" rows="3">{{ $v('about_short_ta') }}</textarea></div>
                    <div class="field"><label>About, in footer (English)</label><textarea name="about_short" rows="3">{{ $v('about_short') }}</textarea></div>
                </div>
                <div class="row2">
                    <div class="field"><label>Footer copyright (Tamil)</label><input type="text" name="footer_text_ta" value="{{ $v('footer_text_ta') }}"></div>
                    <div class="field"><label>Footer copyright (English)</label><input type="text" name="footer_text" value="{{ $v('footer_text') }}"></div>
                </div>
            </div>
            <div class="box">
                <h2>Contact &amp; social</h2>
                <div class="field"><label>Office address</label><textarea name="address" rows="3">{{ $v('address') }}</textarea></div>
                <div class="row2">
                    <div class="field"><label>Phone</label><input type="text" name="phone" value="{{ $v('phone') }}"></div>
                    <div class="field"><label>WhatsApp number (with country code, e.g. 9198…)</label><input type="text" name="whatsapp" value="{{ $v('whatsapp') }}"></div>
                </div>
                <div class="row2">
                    <div class="field"><label>Email</label><input type="email" name="email" value="{{ $v('email') }}">@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label>YouTube channel URL</label><input type="url" name="youtube" value="{{ $v('youtube') }}"></div>
                </div>
                <div class="row2">
                    <div class="field"><label>Facebook URL</label><input type="url" name="facebook" value="{{ $v('facebook') }}"></div>
                    <div class="field"><label>X / Twitter URL</label><input type="url" name="twitter" value="{{ $v('twitter') }}"></div>
                </div>
                <div class="field"><label>Instagram URL</label><input type="url" name="instagram" value="{{ $v('instagram') }}"></div>
            </div>
        </div>
        <div>
            <div class="box">
                <h2>Logo</h2>
                <img class="preview" id="pv-logo" src="{{ site_image('logo', 'ntk-emblem.png') }}" alt="" style="background:#fff;padding:8px">
                <input type="file" name="logo" accept="image/*" data-preview="pv-logo">
                @if(!empty($s['logo']))<label class="check" style="font-weight:400;margin-top:6px"><input type="checkbox" name="remove_logo" value="1"> Go back to the bundled logo</label>@endif
                @error('logo')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="box">
                <h2>Election symbol</h2>
                <img class="preview" id="pv-symbol" src="{{ site_image('symbol', 'election-symbol.jpg') }}" alt="" style="max-height:140px">
                <input type="file" name="symbol" accept="image/*" data-preview="pv-symbol">
                @if(!empty($s['symbol']))<label class="check" style="font-weight:400;margin-top:6px"><input type="checkbox" name="remove_symbol" value="1"> Go back to the bundled symbol</label>@endif
                <div class="row2" style="margin-top:12px">
                    <div class="field"><label>Symbol name (Tamil)</label><input type="text" name="symbol_name_ta" value="{{ $v('symbol_name_ta') }}" placeholder="விவசாயி"></div>
                    <div class="field"><label>Symbol name (English)</label><input type="text" name="symbol_name" value="{{ $v('symbol_name') }}" placeholder="Farmer"></div>
                </div>
                <div class="hint">Shown in the "Look for this symbol" section, the Join page, and as the marker that travels down the home-page road.</div>
            </div>
            @allowed('settings.edit')<button class="btn btn-red">Save settings</button>@else<span style="color:var(--muted)">View only — your role cannot change settings.</span>@endallowed
        </div>
    </div>
</form>
@endsection
