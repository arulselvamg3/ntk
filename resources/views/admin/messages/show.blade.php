@extends('layouts.admin')
@section('title', ($item->type === 'join' ? 'Join request' : 'Message').' from '.$item->name)
@section('content')
<div class="box" style="max-width:760px">
    <table>
        <tr><th style="width:140px">Name</th><td>{{ $item->name }}</td></tr>
        <tr><th>Phone</th><td>@if($item->phone)<a href="tel:{{ $item->phone }}">{{ $item->phone }}</a>@endif</td></tr>
        <tr><th>Email</th><td>@if($item->email)<a href="mailto:{{ $item->email }}">{{ $item->email }}</a>@endif</td></tr>
        <tr><th>District</th><td>{{ $item->district }}</td></tr>
        <tr><th>Subject</th><td>{{ $item->subject }}</td></tr>
        <tr><th>Received</th><td>{{ $item->created_at->format('d M Y, H:i') }}</td></tr>
    </table>
    <p style="white-space:pre-wrap;margin:18px 0">{{ $item->message }}</p>
    <div class="filters"><a class="btn btn-light" href="{{ route('admin.messages.index') }}">← Back</a>
        @allowed('messages.delete')@include('admin.partials.delete', ['action' => route('admin.messages.destroy', $item)])@endallowed</div>
</div>
@endsection
