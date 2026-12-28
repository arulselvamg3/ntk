@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Scheme' : 'New Scheme')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.schemes.update', $item) : route('admin.schemes.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div>
            <div class="box">
                <div class="row2">
                    <div class="field"><label>Title (English) *</label><input type="text" name="title" value="{{ old('title', $item->title) }}" required>@error('title')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label>Title (Tamil)</label><input type="text" name="title_ta" value="{{ old('title_ta', $item->title_ta) }}"></div>
                </div>
                <p class="hint" style="margin-top:0">Write short, simple sentences. Tamil is shown first on the website; English is shown when a visitor switches language.</p>
                <div class="row2">
                    <div class="field"><label>Short summary (Tamil)</label><textarea name="summary_ta" rows="4">{{ old('summary_ta', $item->summary_ta) }}</textarea></div>
                    <div class="field"><label>Short summary (English)</label><textarea name="summary" rows="4">{{ old('summary', $item->summary) }}</textarea></div>
                </div>
                <div class="row2">
                    <div class="field"><label>What people get — Tamil (one per line)</label><textarea name="benefits_ta" rows="5">{{ old('benefits_ta', $item->benefits_ta) }}</textarea></div>
                    <div class="field"><label>What people get — English (one per line)</label><textarea name="benefits" rows="5">{{ old('benefits', $item->benefits) }}</textarea></div>
                </div>
                <div class="field"><label>Who is this for?</label>
                    <div class="filters">
                        @foreach(\App\Support\Audience::ALL as $k => $a)
                            <label class="check" style="margin:0 14px 6px 0"><input type="checkbox" name="who[]" value="{{ $k }}" @checked(in_array($k, old('who', $item->audiences ?? [])))> {{ $a[0] }} / {{ $a[1] }}</label>
                        @endforeach
                    </div>
                </div>
                <div class="field"><label>Full details (Tamil)</label>@include('admin.partials.editor', ['name' => 'body_ta', 'value' => old('body_ta', $item->body_ta)])</div>
                <div class="field"><label>Full details (English)</label>@include('admin.partials.editor', ['name' => 'body', 'value' => old('body', $item->body)])</div>
            </div>
        </div>
        <div>
            <div class="box">
                <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Published</label>
                <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured))> Featured on home page</label>
                <div class="field"><label>Category</label>
                    <select name="category_id"><option value="">— None —</option>
                        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->icon }} {{ $c->name }}</option>@endforeach
                    </select></div>
                <div class="field"><label>Video explanation (YouTube link)</label><input type="url" name="video_url" value="{{ old('video_url', $item->video_url) }}" placeholder="https://www.youtube.com/watch?v=…">@error('video_url')<div class="error">{{ $message }}</div>@enderror</div>
                @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Cover image', 'current' => $item->image, 'hint' => 'If empty, the YouTube thumbnail is used.'])
                @include('admin.partials.file-field', ['name' => 'document', 'label' => 'Document to read / download (PDF)', 'current' => $item->document, 'accept' => 'application/pdf'])
                @include('admin.partials.file-field', ['name' => 'audio', 'label' => 'Recorded audio explanation (MP3)', 'current' => $item->audio, 'accept' => 'audio/*', 'hint' => 'Played by the Listen button. Without it, the phone reads the text aloud.'])
                <div class="row2">
                    <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"></div>
                    <div class="field"><label>Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}"></div>
                </div>
                <button class="btn btn-red">Save scheme</button> <a class="btn btn-light" href="{{ route('admin.schemes.index') }}">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
