@extends('layouts.admin')
@section('title', 'Gallery Photos')
@section('content')
@allowed('gallery.create')
<form class="box" method="post" enctype="multipart/form-data" action="{{ route('admin.gallery.store') }}">
    @csrf
    <h2>Upload photos</h2>
    <div class="row2">
        <div class="field"><label>Photos * (select many, up to 30)</label><input type="file" name="images[]" accept="image/*" multiple required>
            @error('images')<div class="error">{{ $message }}</div>@enderror @error('images.*')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label>Caption (applied to all)</label><input type="text" name="caption" value="{{ old('caption') }}"></div>
    </div>
    <div class="row2">
        <div class="field"><label>Album</label><select name="album_id"><option value="">— None —</option>@foreach($albums as $a)<option value="{{ $a->id }}" @selected(request('album') == $a->id)>{{ $a->title }}</option>@endforeach</select></div>
        <div class="field"><label>Topic</label><select name="category_id"><option value="">— None —</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
    </div>
    <div class="row2">
        <div class="field"><label>Related scheme</label><select name="scheme_id"><option value="">— None —</option>@foreach($schemes as $s)<option value="{{ $s->id }}">{{ $s->title }}</option>@endforeach</select>
            <div class="hint">Photos linked to a scheme also appear on that scheme's page.</div></div>
    </div>
    <button class="btn btn-red">⬆ Upload</button>
</form>
@endallowed
<div class="box">
    <form class="filters" style="margin-bottom:14px">
        <select name="album" onchange="this.form.submit()"><option value="">All albums</option>@foreach($albums as $a)<option value="{{ $a->id }}" @selected(request('album') == $a->id)>{{ $a->title }}</option>@endforeach</select>
    </form>
    @if($items->count())
        <div class="grid-photos">
            @foreach($items as $p)
                <div class="photo">
                    <img src="{{ $p->url }}" alt="" loading="lazy">
                    <div>
                        <b>{{ \Illuminate\Support\Str::limit($p->caption ?? $p->title, 40) }}</b><br>
                        <small style="color:var(--muted)">{{ $p->album->title ?? 'No album' }}</small>
                        <div class="actions">@allowed('gallery.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.gallery.edit', $p) }}">Edit</a>@endallowed
                            @allowed('gallery.delete')@include('admin.partials.delete', ['action' => route('admin.gallery.destroy', $p), 'confirm' => 'Delete this photo?'])@endallowed</div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $items->links() }}
    @else<div class="empty">No photos uploaded yet.</div>@endif
</div>
@endsection
