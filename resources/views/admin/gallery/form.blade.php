@extends('layouts.admin')
@section('title', 'Edit Photo')
@section('content')
<form class="box" method="post" enctype="multipart/form-data" action="{{ route('admin.gallery.update', $item) }}" style="max-width:640px">
    @csrf @method('PUT')
    <div class="field"><label>Image</label><img id="pv-image" class="preview" src="{{ $item->url }}" alt="" style="max-height:260px"><input type="file" name="image" accept="image/*" data-preview="pv-image"></div>
    <div class="field"><label>Title</label><input type="text" name="title" value="{{ old('title', $item->title) }}"></div>
    <div class="field"><label>Caption</label><input type="text" name="caption" value="{{ old('caption', $item->caption) }}"></div>
    <div class="row2">
        <div class="field"><label>Album</label><select name="album_id"><option value="">— None —</option>@foreach($albums as $a)<option value="{{ $a->id }}" @selected(old('album_id', $item->album_id) == $a->id)>{{ $a->title }}</option>@endforeach</select></div>
        <div class="field"><label>Related scheme</label><select name="scheme_id"><option value="">— None —</option>@foreach($schemes as $s)<option value="{{ $s->id }}" @selected(old('scheme_id', $item->scheme_id) == $s->id)>{{ $s->title }}</option>@endforeach</select></div>
    </div>
    <div class="field"><label>Topic</label><select name="category_id"><option value="">— None —</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}"></div>
    <button class="btn btn-red">Save</button> <a class="btn btn-light" href="{{ route('admin.gallery.index') }}">Cancel</a>
</form>
@endsection
