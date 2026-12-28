@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Leader' : 'Add Leader')
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.leaders.update', $item) : route('admin.leaders.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="box">
            <div class="row2">
                <div class="field"><label>Name (English) *</label><input type="text" name="name" value="{{ old('name', $item->name) }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label>Name (Tamil)</label><input type="text" name="name_ta" value="{{ old('name_ta', $item->name_ta) }}"></div>
            </div>
            <div class="row2">
                <div class="field"><label>Designation *</label><input type="text" name="designation" value="{{ old('designation', $item->designation) }}" required placeholder="Chief Coordinator">@error('designation')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label>Region / district</label><input type="text" name="region" value="{{ old('region', $item->region) }}"></div>
            </div>
            <div class="row2">
                <div class="field"><label>Phone</label><input type="text" name="phone" value="{{ old('phone', $item->phone) }}"></div>
                <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email', $item->email) }}"></div>
            </div>
            <div class="field"><label>Designation (Tamil)</label><input type="text" name="designation_ta" value="{{ old('designation_ta', $item->designation_ta) }}" placeholder="தலைமை ஒருங்கிணைப்பாளர்"></div>
            <div class="field"><label>Quote (shown on the home page)</label><input type="text" name="quote" value="{{ old('quote', $item->quote) }}"><div class="hint">Only enter words this person actually said.</div></div>
            <div class="row2">
                <div class="field"><label>Biography (Tamil)</label><textarea name="bio_ta" rows="7">{{ old('bio_ta', $item->bio_ta) }}</textarea></div>
                <div class="field"><label>Biography (English)</label><textarea name="bio" rows="7">{{ old('bio', $item->bio) }}</textarea></div>
            </div>
        </div>
        <div class="box">
            <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Show on website</label>
            <div class="field"><label>Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"></div>
            @include('admin.partials.image-field', ['name' => 'photo', 'label' => 'Photo', 'current' => $item->photo, 'hint' => 'Square photos look best.'])
            <button class="btn btn-red">Save</button> <a class="btn btn-light" href="{{ route('admin.leaders.index') }}">Cancel</a>
        </div>
    </div>
</form>
@endsection
