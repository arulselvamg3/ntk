{{-- params: $name, $label, $current (path or null), $hint --}}
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <img id="pv-{{ $name }}" class="preview" src="{{ $current ? asset('storage/'.$current) : '' }}" alt="" style="{{ $current ? '' : 'display:none' }}">
    <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/*" data-preview="pv-{{ $name }}">
    @if($current)<label class="check" style="font-weight:400;margin-top:6px"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove current image</label>@endif
    @if(!empty($hint))<div class="hint">{{ $hint }}</div>@endif
    @error($name)<div class="error">{{ $message }}</div>@enderror
</div>
