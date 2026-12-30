{{-- "Where do you live?": Tamil Nadu (district) or abroad (country + native district). params: $c (Cadre|null), $admin (bool) --}}
@php
    $c = $c ?? null;
    $abroad = old('lives', ($c?->country ? 'abroad' : 'tn')) === 'abroad';
    $country = old('country', $c?->country);
    $district = old('district', $c?->district);
    $lbl = fn ($en) => empty($admin) ? __($en) : $en;
@endphp
<div class="field" data-lives>
    <label>{{ $lbl('Where do you live?') }} *</label>
    <div class="seg-radio lives">
        <label><input type="radio" name="lives" value="tn" @checked(! $abroad)> {{ $lbl('In Tamil Nadu / India') }}</label>
        <label><input type="radio" name="lives" value="abroad" @checked($abroad)> {{ $lbl('Abroad (migrant)') }}</label>
    </div>
</div>
<div class="{{ empty($admin) ? 'form-row' : 'row2' }}">
    <div class="field" data-abroad @unless($abroad) hidden @endunless>
        <label for="country">{{ $lbl('Country') }} *</label>
        <select id="country" name="country" @disabled(! $abroad)>
            <option value="">{{ $lbl('Choose') }}</option>
            @foreach(\App\Support\Portal::COUNTRIES as $k)<option value="{{ $k }}" @selected($country === $k)>{{ $lbl($k) }}</option>@endforeach
        </select>
        @error('country')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="district"><span data-tn @if($abroad) hidden @endif>{{ $lbl('District') }}{{ empty($admin) ? ' *' : '' }}</span><span data-abroad @unless($abroad) hidden @endunless>{{ $lbl('Native district') }} <span class="muted">({{ $lbl('optional') }})</span></span></label>
        <select id="district" name="district" @if(! $abroad && empty($admin)) required @endif data-district-required="{{ empty($admin) ? '1' : '0' }}">
            <option value="">{{ $lbl('Choose') }}</option>
            @foreach(\App\Support\Portal::districts() as $d)<option value="{{ $d }}" @selected($district === $d)>{{ $lbl($d) }}</option>@endforeach
        </select>
        @error('district')<div class="error">{{ $message }}</div>@enderror
    </div>
</div>
@once
<script>// "Where do you live?": abroad shows the country and makes the district optional.
document.querySelectorAll('[data-lives]').forEach((box) => {
    const form = box.closest('form');
    const sync = () => {
        const abroad = form.querySelector('input[name="lives"]:checked')?.value === 'abroad';
        form.querySelectorAll('[data-abroad]').forEach((el) => { el.hidden = !abroad; });
        form.querySelectorAll('[data-tn]').forEach((el) => { el.hidden = abroad; });
        const country = form.querySelector('select[name="country"]');
        if (country) { country.disabled = !abroad; country.required = abroad; }
        const district = form.querySelector('select[name="district"]');
        if (district) district.required = !abroad && district.dataset.districtRequired === '1';
    };
    box.addEventListener('change', sync);
    sync();
});
</script>
@endonce
