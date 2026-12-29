@extends('layouts.admin')
@section('title', $item->exists ? 'Edit board' : 'New board')
@section('content')
<form method="post" action="{{ $item->exists ? route('admin.boards.update', $item) : route('admin.boards.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="row2">
                <div class="field"><label>Name (English) *</label><input type="text" name="name" value="{{ old('name', $item->name) }}" required></div>
                <div class="field"><label>Name (Tamil)</label><input type="text" name="name_ta" value="{{ old('name_ta', $item->name_ta) }}"></div>
            </div>
            <div class="row2">
                <div class="field"><label>Description (English)</label><input type="text" name="description" value="{{ old('description', $item->description) }}"></div>
                <div class="field"><label>Description (Tamil)</label><input type="text" name="description_ta" value="{{ old('description_ta', $item->description_ta) }}"></div>
            </div>
            <div class="field"><label>Icon</label>
                <div class="icon-pick">
                    @foreach(['film', 'chat', 'bulb', 'info', 'mic', 'people', 'play', 'image', 'shield', 'flag', 'scroll', 'hand'] as $ic)
                        <label title="{{ $ic }}"><input type="radio" name="icon" value="{{ $ic }}" @checked(old('icon', $item->icon) === $ic)><span>@icon($ic)</span></label>
                    @endforeach
                </div></div>
        </div>
        <div class="box">
            <label class="check"><input type="checkbox" name="wants_link" value="1" @checked(old('wants_link', $item->wants_link))> Ask for the published link</label>
            <label class="check"><input type="checkbox" name="is_locked" value="1" @checked(old('is_locked', $item->is_locked))> Only moderators can start discussions</label>
            <label class="check"><input type="checkbox" name="is_official" value="1" @checked(old('is_official', $item->is_official))> Official updates (posted from the CMS only)</label>
            <div class="field"><label>Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}" min="0"></div>
            <div class="field"><label>Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}"></div>
            <button class="btn btn-red">Save board</button> <a class="btn btn-light" href="{{ route('admin.boards.index') }}">Cancel</a>
        </div>
    </div>
</form>
@endsection
