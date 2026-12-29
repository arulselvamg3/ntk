@php($site = \App\Models\Setting::all_cached())
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $heading }}</title></head>
<body style="margin:0;padding:0;background:#f5f1ec;font-family:Arial,'Noto Sans Tamil',sans-serif;color:#1d1416">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f1ec;padding:24px 12px">
<tr><td align="center">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:14px;overflow:hidden">
        <tr><td style="background:#140d0f;padding:18px 24px;color:#ffffff;font-size:18px;font-weight:bold">
            {{ app()->getLocale() === 'ta' ? ($site['site_name_ta'] ?? 'நாம் தமிழர் கட்சி') : ($site['site_name'] ?? 'Naam Tamilar Katchi') }}
        </td></tr>
        <tr><td style="height:4px;background:#e3241b;font-size:0;line-height:0">&nbsp;</td></tr>
        <tr><td style="padding:28px 24px 8px">
            <h1 style="margin:0 0 16px;font-size:22px;line-height:1.3">{{ $heading }}</h1>
            @foreach($lines as $line)
                <p style="margin:0 0 14px;font-size:16px;line-height:1.6;color:#3d3235">{!! nl2br(e($line)) !!}</p>
            @endforeach
            @if($actionUrl)
                <p style="margin:22px 0 8px"><a href="{{ $actionUrl }}" style="display:inline-block;padding:13px 26px;border-radius:999px;background:#e3241b;color:#ffffff;text-decoration:none;font-weight:bold;font-size:16px">{{ $actionLabel ?? $actionUrl }}</a></p>
                <p style="margin:0 0 14px;font-size:13px;color:#8a7d80;word-break:break-all">{{ $actionUrl }}</p>
            @endif
            @if($note)<p style="margin:18px 0 0;padding:12px 14px;border-radius:10px;background:#f5f1ec;font-size:14px;color:#5a4e51">{{ $note }}</p>@endif
        </td></tr>
        <tr><td style="padding:18px 24px 24px;font-size:13px;color:#8a7d80;border-top:1px solid #eee5dc">
            {{ __('This email was sent by the NTK website. Please do not reply to it.') }}<br>
            <a href="{{ url('/') }}" style="color:#e3241b">{{ preg_replace('#^https?://#', '', url('/')) }}</a>
        </td></tr>
    </table>
</td></tr>
</table>
</body>
</html>
