{{-- "Turn on notifications" and "Install app" for the cadre app. $tile = shown as dashboard tiles. pwa.js shows the ones this phone can use. --}}
@php($pushAttrs = 'data-push-toggle hidden data-on="'.e(__('Notifications on')).'" data-off="'.e(__('Turn on notifications')).'" data-blocked="'.e(__('Notifications blocked')).'"'
    .' data-needinstall="'.e(__('Turn on notifications')).'" data-ios="'.e(__('On iPhone: tap Share, then "Add to Home Screen". Open the app from the Home Screen and turn notifications on there.')).'"'
    .' data-blockedhelp="'.e(__('Notifications are blocked for this site. Allow them in the browser settings (the lock icon next to the address), then try again.')).'"'
    .' data-fail="'.e(__('Could not change notifications')).'"')
@php($installAttrs = 'data-pwa-install hidden data-ios="'.e(__('On iPhone: tap Share, then "Add to Home Screen".')).'"')
@if(! empty($tile))
    @if(\App\Support\Push::on())
        <a href="#" {!! $pushAttrs !!} style="--c:#c8102e"><span class="ic">@icon('bell')</span><b data-push-label>{{ __('Turn on notifications') }}</b><small>{{ __('New videos and party news on your phone') }}</small></a>
    @endif
    <a href="#" {!! $installAttrs !!} style="--c:#0f8b8d"><span class="ic">@icon('install')</span><b>{{ __('Install app') }}</b><small>{{ __('NTK IT Wing on your home screen') }}</small></a>
@else
    @if(\App\Support\Push::on())
        <button type="button" {!! $pushAttrs !!}>@icon('bell') <span data-push-label>{{ __('Turn on notifications') }}</span></button>
    @endif
    <button type="button" {!! $installAttrs !!}>@icon('install') {{ __('Install app') }}</button>
@endif
