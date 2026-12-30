@extends('layouts.admin')
@section('title', 'Scheme Categories')
@section('actions')@allowed('categories.create')<a class="btn btn-red" href="{{ route('admin.categories.create') }}">+ Add category</a>@endallowed @endsection
@section('content')
<div class="box">
    <form class="filters" style="margin-bottom:14px"><input type="search" name="q" value="{{ request('q') }}" placeholder="Search topics…"><button class="btn btn-light">Search</button>@if(request('q'))<a class="btn btn-light" href="{{ url()->current() }}">Clear</a>@endif</form>
    <table>
        <tr><th>Icon</th><th>Name</th><th>Tamil</th><th>Schemes</th><th>Order</th><th></th></tr>
        @forelse($items as $c)
            <tr><td><span style="display:inline-grid;place-items:center;width:40px;height:40px;border-radius:12px;color:#fff;background:{{ $c->color }}">@icon($c->icon)</span></td><td><b>{{ $c->name }}</b><br><small style="color:var(--muted)">/{{ $c->slug }}</small></td>
                <td>{{ $c->name_ta }}</td><td>{{ $c->schemes_count }}</td><td>{{ $c->sort_order }}</td>
                <td class="actions">@allowed('categories.edit')<a class="btn btn-light btn-sm" href="{{ route('admin.categories.edit', $c) }}">Edit</a>@endallowed
                    @allowed('categories.delete')@include('admin.partials.delete', ['action' => route('admin.categories.destroy', $c), 'confirm' => 'Delete this category? Its schemes will become uncategorised.'])@endallowed</td></tr>
        @empty <tr><td colspan="6" class="empty">No categories yet.</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection
