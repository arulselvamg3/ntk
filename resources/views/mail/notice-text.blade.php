{{ $heading }}

@foreach($lines as $line)
{{ $line }}

@endforeach
@if($actionUrl)
{{ $actionLabel }}: {{ $actionUrl }}

@endif
@if($note)
{{ $note }}

@endif
--
{{ __('This email was sent by the NTK website. Please do not reply to it.') }}
{{ url('/') }}
