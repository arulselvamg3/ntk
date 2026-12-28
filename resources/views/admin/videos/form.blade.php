@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Video' : 'New '.($item->type_label))
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.videos.update', $item) : route('admin.videos.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="field"><label>YouTube link *</label><input type="text" name="youtube_url" id="yt" value="{{ old('youtube_url', $item->youtube_url) }}" required placeholder="https://www.youtube.com/watch?v=… or https://youtu.be/…">
                @error('youtube_url')<div class="error">{{ $message }}</div>@enderror</div>
            <img id="yt-thumb" class="preview" src="{{ $item->thumb_url }}" alt="" style="{{ $item->youtube_url ? '' : 'display:none' }};max-height:200px">
            <div class="row2">
                <div class="field"><label>Title (English) *</label><input type="text" name="title" value="{{ old('title', $item->title) }}" required>@error('title')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label>Title (Tamil)</label><input type="text" name="title_ta" value="{{ old('title_ta', $item->title_ta) }}"></div>
            </div>
            <div class="row2">
                <div class="field"><label>Description (Tamil)</label><textarea name="description_ta" rows="5">{{ old('description_ta', $item->description_ta) }}</textarea></div>
                <div class="field"><label>Description (English)</label><textarea name="description" rows="5">{{ old('description', $item->description) }}</textarea></div>
            </div>
            <div class="row2">
                <div class="field"><label>Solutions discussed — Tamil (one per line)</label><textarea name="solutions_ta" rows="5">{{ old('solutions_ta', $item->solutions_ta) }}</textarea></div>
                <div class="field"><label>Solutions discussed — English (one per line)</label><textarea name="solutions" rows="5">{{ old('solutions', $item->solutions) }}</textarea></div>
            </div>
            <div class="hint">Shown as a checklist with the video.</div>
        </div>
        <div class="box">
            <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Published</label>
            <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured))> Featured</label>
            <div class="field"><label>Type *</label>
                <select name="type">@foreach(\App\Models\Video::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('type', $item->type) === $k)>{{ $v }}</option>@endforeach</select></div>
            <div class="field"><label>Topic</label>
                <select name="category_id"><option value="">— From linked scheme —</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                </select><div class="hint">Puts the video on that topic's stop on the home-page road.</div></div>
            <div class="field"><label>Linked scheme</label>
                <select name="scheme_id"><option value="">— None —</option>
                    @foreach($schemes as $s)<option value="{{ $s->id }}" @selected(old('scheme_id', $item->scheme_id) == $s->id)>{{ $s->title }}</option>@endforeach
                </select><div class="hint">Explanation videos appear on the scheme's page.</div></div>
            <div class="field"><label>Speaker</label><input type="text" name="speaker" value="{{ old('speaker', $item->speaker) }}"></div>
            <div class="field"><label>Event / place</label><input type="text" name="event" value="{{ old('event', $item->event) }}"></div>
            <div class="field"><label>Date</label><input type="date" name="recorded_on" value="{{ old('recorded_on', $item->recorded_on?->format('Y-m-d')) }}"></div>
            @include('admin.partials.image-field', ['name' => 'thumbnail', 'label' => 'Custom thumbnail (optional)', 'current' => $item->thumbnail, 'hint' => 'YouTube thumbnail is used by default.'])
            <div class="field"><label>Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}"></div>
            <button class="btn btn-red">Save video</button> <a class="btn btn-light" href="{{ route('admin.videos.index') }}">Cancel</a>
        </div>
    </div>
</form>
@push('scripts')
<script>
document.getElementById('yt').addEventListener('input', e => {
    const m = e.target.value.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{11})/);
    const img = document.getElementById('yt-thumb');
    if (m) { img.src = 'https://i.ytimg.com/vi/' + m[1] + '/hqdefault.jpg'; img.style.display = 'block'; }
});
</script>
@endpush
@endsection
