@php($dashboard = ! auth()->user()->isPersonal())
@php($body = view('pages._notifications-list', ['notifications' => $notifications])->render())
@if($dashboard)
    <x-layouts.dashboard :title="__('Notifications')" :area="auth()->user()->isAdmin() ? 'admin' : 'vendor'">{!! $body !!}</x-layouts.dashboard>
@else
    <x-layouts.app :title="__('Notifications')"><div class="container py-5" style="max-width:760px"><h1 class="section-title mb-4">{{ __('Notifications') }}</h1>{!! $body !!}</div></x-layouts.app>
@endif
