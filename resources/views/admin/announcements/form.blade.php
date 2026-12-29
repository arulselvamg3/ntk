@extends('layouts.admin')
@section('title', $item->exists ? 'Edit announcement' : 'New announcement')
@section('content')
<form method="post" action="{{ $item->exists ? route('admin.announcements.update', $item) : route('admin.announcements.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="row2">
                <div class="field"><label>Title (Tamil)</label><input type="text" name="title_ta" value="{{ old('title_ta', $item->title_ta) }}"></div>
                <div class="field"><label>Title (English) *</label><input type="text" name="title" value="{{ old('title', $item->title) }}" required></div>
            </div>
            <div class="row2">
                <div class="field"><label>Message (Tamil)</label><textarea name="body_ta" rows="6">{{ old('body_ta', $item->body_ta) }}</textarea></div>
                <div class="field"><label>Message (English)</label><textarea name="body" rows="6">{{ old('body', $item->body) }}</textarea></div>
            </div>
        </div>
        <div class="box">
            <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Published</label>
            <label class="check"><input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $item->is_pinned))> Pinned to the top</label>
            <div class="field"><label>Attach a library resource</label>
                <select name="resource_id"><option value="">— None —</option>@foreach($resources as $r)<option value="{{ $r->id }}" @selected(old('resource_id', $item->resource_id) == $r->id)>{{ $r->title }}</option>@endforeach</select></div>
            <div class="field"><label>Link</label><input type="url" name="link_url" value="{{ old('link_url', $item->link_url) }}" placeholder="https://"></div>
            <button class="btn btn-red">Save</button> <a class="btn btn-light" href="{{ route('admin.announcements.index') }}">Cancel</a>
        </div>
    </div>
</form>
@endsection
