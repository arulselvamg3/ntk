@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Album' : 'New Album')
@section('content')
<form class="box" method="post" action="{{ $item->exists ? route('admin.albums.update', $item) : route('admin.albums.store') }}" style="max-width:640px">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="field"><label>Title *</label><input type="text" name="title" value="{{ old('title', $item->title) }}" required>@error('title')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label>Title (Tamil)</label><input type="text" name="title_ta" value="{{ old('title_ta', $item->title_ta) }}"></div>
    <div class="row2">
        <div class="field"><label>Event date</label><input type="date" name="event_date" value="{{ old('event_date', $item->event_date?->format('Y-m-d')) }}"></div>
        <div class="field"><label>Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}"></div>
    </div>
    <div class="field"><label>Description</label><textarea name="description" rows="3">{{ old('description', $item->description) }}</textarea></div>
    <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Show on website</label>
    <button class="btn btn-red">Save</button> <a class="btn btn-light" href="{{ route('admin.albums.index') }}">Cancel</a>
</form>
@endsection
