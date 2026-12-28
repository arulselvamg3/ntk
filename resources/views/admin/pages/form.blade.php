@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Page' : 'New Page')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.pages.update', $item) : route('admin.pages.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="field"><label>Title *</label><input type="text" name="title" value="{{ old('title', $item->title) }}" required>@error('title')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field"><label>Title (Tamil)</label><input type="text" name="title_ta" value="{{ old('title_ta', $item->title_ta) }}"></div>
            <div class="field"><label>Content (Tamil)</label>@include('admin.partials.editor', ['name' => 'content_ta', 'value' => old('content_ta', $item->content_ta)])</div>
            <div class="field"><label>Content (English)</label>@include('admin.partials.editor', ['name' => 'content', 'value' => old('content', $item->content)])</div>
        </div>
        <div class="box">
            <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Published</label>
            <label class="check"><input type="checkbox" name="show_in_menu" value="1" @checked(old('show_in_menu', $item->show_in_menu))> Show in main menu</label>
            <div class="field"><label>Menu order</label><input type="number" name="menu_order" value="{{ old('menu_order', $item->menu_order ?? 0) }}"></div>
            <div class="field"><label>Slug (URL)</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}"><div class="hint">Page will be at /p/your-slug</div></div>
            <div class="field"><label>Subtitle / meta description</label><textarea name="meta_description" rows="3">{{ old('meta_description', $item->meta_description) }}</textarea></div>
            @include('admin.partials.image-field', ['name' => 'banner', 'label' => 'Banner image', 'current' => $item->banner])
            <button class="btn btn-red">Save page</button> <a class="btn btn-light" href="{{ route('admin.pages.index') }}">Cancel</a>
        </div>
    </div>
</form>
@endsection
