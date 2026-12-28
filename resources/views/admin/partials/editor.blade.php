{{-- Rich-text editor (Quill) writing into a hidden input. params: $name, $value --}}
@once
@push('head')<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
document.querySelectorAll('[data-editor]').forEach(el => {
    const input = document.getElementById(el.dataset.editor);
    const q = new Quill(el, { theme: 'snow', modules: { toolbar: [
        [{ header: [2, 3, false] }], ['bold', 'italic', 'underline'], [{ list: 'ordered' }, { list: 'bullet' }],
        ['blockquote', 'link', 'image'], [{ align: [] }], ['clean'] ] } });
    q.root.innerHTML = input.value;
    input.closest('form').addEventListener('submit', () => { input.value = q.getText().trim() ? q.root.innerHTML : ''; });
});
</script>
@endpush
@endonce
<input type="hidden" id="ed-{{ $name }}" name="{{ $name }}" value="{{ $value }}">
<div class="editor" data-editor="ed-{{ $name }}"></div>
@error($name)<div class="error">{{ $message }}</div>@enderror
