@extends('layouts.portal')
@section('title', __('New post'))
@section('heading', __('New post'))

@section('portal')
<div class="narrow" style="width:100%;max-width:820px">
    <form class="form" method="post" action="{{ route('portal.forum.store') }}">
        @csrf
        <div class="field"><label>{{ __('Where does it belong?') }} *</label>
            <div class="pickboard">
                @foreach($boards as $b)
                    <label><input type="radio" name="board_id" value="{{ $b->id }}" data-link="{{ $b->wants_link ? 1 : 0 }}" @checked(old('board_id', $selected->id) == $b->id)>
                        <span>@icon($b->icon)<b>{{ $b->tr('name') }}</b></span></label>
                @endforeach
            </div>
        </div>
        <div class="field" id="link-field"><label for="link_url">{{ __('Link to what you published') }} <span class="req">*</span></label>
            <input id="link_url" name="link_url" type="url" value="{{ old('link_url') }}" placeholder="https://www.instagram.com/reel/…">
            <small class="muted">{{ __('YouTube, Instagram, Facebook, X or any public link.') }}</small>
            @error('link_url')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label for="title">{{ __('Title') }} *</label>
            <input id="title" name="title" value="{{ old('title') }}" required minlength="4" maxlength="160">
            @error('title')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label for="body">{{ __('Say a little more') }} *</label>
            <textarea id="body" name="body" rows="6" required minlength="5" maxlength="5000" placeholder="{{ __('What is it about? What feedback do you want?') }}">{{ old('body') }}</textarea>
            @error('body')<div class="error">{{ $message }}</div>@enderror</div>
        @if($resources->count())
            <div class="field"><label for="resource_id">{{ __('Made from a library resource?') }} <span class="muted">({{ __('optional') }})</span></label>
                <select id="resource_id" name="resource_id">
                    <option value="">{{ __('No') }}</option>
                    @foreach($resources as $r)<option value="{{ $r->id }}" @selected(old('resource_id', $resourceId) == $r->id)>{{ $r->tr('title') }}</option>@endforeach
                </select></div>
        @endif
        <button class="btn" style="width:100%">@icon('upload') {{ __('Post') }}</button>
    </form>
</div>
@push('scripts')
<script>
(() => {
    const field = document.getElementById('link-field'), input = document.getElementById('link_url');
    const sync = () => {
        const on = document.querySelector('input[name=board_id]:checked')?.dataset.link === '1';
        input.required = on;
        field.querySelector('.req').style.display = on ? '' : 'none';
    };
    document.querySelectorAll('input[name=board_id]').forEach(r => r.addEventListener('change', sync));
    sync();
})();
</script>
@endpush
@endsection
