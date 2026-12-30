@extends('layouts.admin')
@section('title', $item->exists ? 'Edit resource' : 'New '.strtolower($item->kind_label).' resource')
@section('content')
@php($maxMb = round(config('portal.max_upload_kb') / 1024))
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.resources.update', $item) : route('admin.resources.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="row2">
                <div class="field"><label>Title (English) *</label><input type="text" name="title" value="{{ old('title', $item->title) }}" required></div>
                <div class="field"><label>Title (Tamil)</label><input type="text" name="title_ta" value="{{ old('title_ta', $item->title_ta) }}"></div>
            </div>
            <div class="box" style="background:var(--bg);margin-bottom:16px">
                <h2>The file</h2>
                <div class="field"><label>Upload a file (up to {{ $maxMb }} MB)</label>
                    @if($item->file_path)<div style="margin-bottom:6px"><a href="{{ route('admin.resources.download', $item) }}">{{ $item->file_name }}</a> <small>({{ $item->size_label }})</small></div>@endif
                    <input type="file" name="file">
                    @if($item->file_path)<label class="check" style="font-weight:400;margin-top:6px"><input type="checkbox" name="remove_file" value="1"> Remove current file</label>@endif
                    @error('file')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label>Watch link (YouTube, Instagram, Facebook…)</label><input type="url" name="external_url" value="{{ old('external_url', $item->external_url) }}" placeholder="https://">
                    <div class="hint">Cadres open this to watch and share it, so the views count on the party's own page.</div>
                    @error('external_url')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label>Original file link (Google Drive)</label><input type="url" name="download_url" value="{{ old('download_url', $item->download_url) }}" placeholder="https://drive.google.com/…">
                    <div class="hint">The original video file cadres download to make their reels. Best for big files. In Drive set sharing to "Anyone with the link".</div>
                    @error('download_url')<div class="error">{{ $message }}</div>@enderror</div>
            </div>
            <div class="row2">
                <div class="field"><label>Description (Tamil)</label><textarea name="description_ta" rows="5">{{ old('description_ta', $item->description_ta) }}</textarea></div>
                <div class="field"><label>Description (English)</label><textarea name="description" rows="5">{{ old('description', $item->description) }}</textarea></div>
            </div>
            <div class="row2">
                <div class="field"><label>How to use it — Tamil (one point per line)</label><textarea name="usage_notes_ta" rows="5" placeholder="Talking points, do / don't, suggested captions…">{{ old('usage_notes_ta', $item->usage_notes_ta) }}</textarea></div>
                <div class="field"><label>How to use it — English (one point per line)</label><textarea name="usage_notes" rows="5">{{ old('usage_notes', $item->usage_notes) }}</textarea></div>
            </div>
            <div class="field"><label>Sources (one per line: <code>Label | https://link</code>)</label><textarea name="sources" rows="4" placeholder="Census 2011, Tamil Nadu | https://censusindia.gov.in/…">{{ old('sources', $item->sources) }}</textarea></div>
        </div>
        <div class="box">
            <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Published</label>
            <div class="field"><label>Type *</label>
                <select name="kind">@foreach(\App\Support\Portal::KINDS as $k => [$v])<option value="{{ $k }}" @selected(old('kind', $item->kind) === $k)>{{ $v }}</option>@endforeach</select></div>
            <div class="field"><label>Date of the clip *</label><input type="date" name="clip_date" value="{{ old('clip_date', $item->clip_date?->format('Y-m-d')) }}" required>
                <div class="hint">The day of the speech / event. Puts the clip on that day in the portal's video calendar.</div></div>
            <div class="field"><label>Topic</label>
                <select name="category_id"><option value="">— None —</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div class="field"><label>Who can see it *</label>
                <select name="min_level">@foreach(\App\Support\Portal::LEVELS as $k => $v)<option value="{{ $k }}" @selected(old('min_level', $item->min_level) === $k)>{{ $k === 'member' ? 'Every verified cadre' : $v.'s and above' }}</option>@endforeach</select></div>
            @include('admin.partials.image-field', ['name' => 'thumbnail', 'label' => 'Preview picture', 'current' => $item->thumbnail, 'hint' => 'For YouTube links the video thumbnail is used automatically.'])
            <div class="field"><label>Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}"></div>
            <button class="btn btn-red">Save resource</button> <a class="btn btn-light" href="{{ route('admin.resources.index') }}">Cancel</a>
        </div>
    </div>
</form>
@endsection
