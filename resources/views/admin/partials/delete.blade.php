<form method="post" action="{{ $action }}" data-confirm="{{ $confirm ?? 'Delete this item? This cannot be undone.' }}">
    @csrf @method('DELETE')
    <button class="btn btn-danger btn-sm">Delete</button>
</form>
