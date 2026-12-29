@extends('layouts.admin')
@section('title', $item->exists ? 'Edit update' : 'Post today’s update')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.updates.update', $item) : route('admin.updates.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="field"><label>Title *</label><input type="text" name="title" value="{{ old('title', $item->title) }}" required maxlength="160" placeholder="e.g. இன்றைய பணி: நீர் மேலாண்மை காணொளி"></div>
            <div class="field"><label>Update *</label><textarea name="body" rows="12" required maxlength="10000" placeholder="What happened today, what cadres should do, hashtags to use…">{{ old('body', $item->body) }}</textarea>
                <div class="hint">Plain text. Line breaks are kept. Write in Tamil, English or both.</div></div>
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Picture (optional)', 'current' => $item->image])
        </div>
        <div class="box">
            <div class="field"><label>Board *</label>
                <select name="board_id">@forelse($boards as $b)<option value="{{ $b->id }}" @selected(old('board_id', $item->board_id) == $b->id)>{{ $b->name }}</option>@empty<option value="">No official board yet</option>@endforelse</select></div>
            <label class="check"><input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $item->is_pinned))> Pin to the top</label>
            <label class="check"><input type="checkbox" name="is_locked" value="1" @checked(old('is_locked', $item->is_locked))> Close comments</label>
            <div class="field"><label>Attach a library resource</label>
                <select name="resource_id"><option value="">— None —</option>@foreach($resources as $r)<option value="{{ $r->id }}" @selected(old('resource_id', $item->resource_id) == $r->id)>{{ $r->title }}</option>@endforeach</select></div>
            <div class="field"><label>Link</label><input type="url" name="link_url" value="{{ old('link_url', $item->link_url) }}" placeholder="https://"></div>
            <button class="btn btn-red">{{ $item->exists ? 'Save' : 'Post update' }}</button> <a class="btn btn-light" href="{{ route('admin.updates.index') }}">Cancel</a>
        </div>
    </div>
</form>
@endsection
