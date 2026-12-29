@extends('layouts.admin')
@section('title', $item->exists ? 'Edit article' : 'New '.strtolower($item->type_label))
@section('content')
<form method="post" action="{{ $item->exists ? route('admin.knowledge.update', $item) : route('admin.knowledge.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="row2">
                <div class="field"><label>Title (English) *</label><input type="text" name="title" value="{{ old('title', $item->title) }}" required></div>
                <div class="field"><label>Title (Tamil)</label><input type="text" name="title_ta" value="{{ old('title_ta', $item->title_ta) }}"></div>
            </div>
            <div class="box factcheck-only" style="background:var(--bg);margin-bottom:16px">
                <h2>Fact check</h2>
                <div class="row2">
                    <div class="field"><label>The claim (Tamil)</label><textarea name="claim_ta" rows="2">{{ old('claim_ta', $item->claim_ta) }}</textarea></div>
                    <div class="field"><label>The claim (English)</label><textarea name="claim" rows="2">{{ old('claim', $item->claim) }}</textarea></div>
                </div>
                <div class="field"><label>Verdict *</label>
                    <select name="verdict"><option value="">— Choose —</option>@foreach(\App\Support\Portal::VERDICTS as $k => [$v])<option value="{{ $k }}" @selected(old('verdict', $item->verdict) === $k)>{{ $v }}</option>@endforeach</select>
                    @error('verdict')<div class="error">{{ $message }}</div>@enderror</div>
            </div>
            <div class="row2">
                <div class="field"><label>Short summary (Tamil)</label><textarea name="summary_ta" rows="4">{{ old('summary_ta', $item->summary_ta) }}</textarea></div>
                <div class="field"><label>Short summary (English)</label><textarea name="summary" rows="4">{{ old('summary', $item->summary) }}</textarea></div>
            </div>
            <div class="row2">
                <div class="field"><label>Key facts — Tamil (one per line)</label><textarea name="key_facts_ta" rows="6">{{ old('key_facts_ta', $item->key_facts_ta) }}</textarea></div>
                <div class="field"><label>Key facts — English (one per line)</label><textarea name="key_facts" rows="6">{{ old('key_facts', $item->key_facts) }}</textarea></div>
            </div>
            <div class="field"><label>Full article (Tamil)</label>@include('admin.partials.editor', ['name' => 'body_ta', 'value' => old('body_ta', $item->body_ta)])</div>
            <div class="field"><label>Full article (English)</label>@include('admin.partials.editor', ['name' => 'body', 'value' => old('body', $item->body)])</div>
            <div class="field"><label>Sources (one per line: <code>Label | https://link</code>) — every claim needs one</label>
                <textarea name="sources" rows="5" placeholder="RBI Handbook of Statistics on Indian States 2024 | https://rbi.org.in/…">{{ old('sources', $item->sources) }}</textarea></div>
        </div>
        <div class="box">
            <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Published</label>
            <label class="check"><input type="checkbox" name="is_public" value="1" @checked(old('is_public', $item->is_public))> Public (untick = cadres only)</label>
            <div class="field"><label>Type *</label>
                <select name="type" id="kb-type">@foreach(\App\Support\Portal::KB_TYPES as $k => [$v])<option value="{{ $k }}" @selected(old('type', $item->type) === $k)>{{ $v }}</option>@endforeach</select></div>
            <div class="field"><label>Topic</label>
                <select name="category_id"><option value="">— None —</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div class="field"><label>Facts checked on</label><input type="date" name="reviewed_on" value="{{ old('reviewed_on', $item->reviewed_on?->format('Y-m-d')) }}"><div class="hint">Update this whenever you re-check the facts.</div></div>
            <div class="field"><label>Slug</label><input type="text" name="slug" value="{{ old('slug', $item->slug) }}"></div>
            <button class="btn btn-red">Save article</button> <a class="btn btn-light" href="{{ route('admin.knowledge.index') }}">Cancel</a>
        </div>
    </div>
</form>
@push('scripts')
<script>
(() => {
    const sel = document.getElementById('kb-type'), box = document.querySelector('.factcheck-only');
    const sync = () => { box.style.display = sel.value === 'factcheck' ? '' : 'none'; };
    sel.addEventListener('change', sync); sync();
})();
</script>
@endpush
@endsection
