{{-- params: $name, $label, $current (path or null), $accept, $hint --}}
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    @if($current)<div style="margin-bottom:6px"><a href="{{ asset('storage/'.$current) }}" target="_blank">Current file ↗</a></div>@endif
    <input type="file" id="{{ $name }}" name="{{ $name }}" accept="{{ $accept ?? '' }}">
    @if($current)<label class="check" style="font-weight:400;margin-top:6px"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove current file</label>@endif
    @if(!empty($hint))<div class="hint">{{ $hint }}</div>@endif
    @error($name)<div class="error">{{ $message }}</div>@enderror
</div>
