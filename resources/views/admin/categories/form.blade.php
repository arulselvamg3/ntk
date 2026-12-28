@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Category' : 'New Category')
@section('content')
<form class="box" method="post" action="{{ $item->exists ? route('admin.categories.update', $item) : route('admin.categories.store') }}" style="max-width:640px">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="row2">
        <div class="field"><label>Name (English) *</label><input type="text" name="name" value="{{ old('name', $item->name) }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Name (Tamil)</label><input type="text" name="name_ta" value="{{ old('name_ta', $item->name_ta) }}"></div>
    </div>
    <div class="row2">
        <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"><div class="hint">Also sets the topic's colour and its stop number on the home-page road.</div></div>
    </div>
    <div class="field"><label>Icon</label>
        <div class="icon-pick">
            @foreach(\App\Support\Icons::TOPICS as $ic)
                <label title="{{ $ic }}"><input type="radio" name="icon" value="{{ $ic }}" @checked(old('icon', $item->icon ?: 'scroll') === $ic)><span>@icon($ic)</span></label>
            @endforeach
        </div>
        @error('icon')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field"><label>Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}"><div class="hint">Leave blank to generate from the name.</div></div>
    <button class="btn btn-red">Save</button> <a class="btn btn-light" href="{{ route('admin.categories.index') }}">Cancel</a>
</form>
@endsection
