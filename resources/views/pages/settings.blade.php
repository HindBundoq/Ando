@php($personal = $user->isPersonal())
@php($form = view($personal ? 'pages._personal-settings-form' : 'pages._settings-form', compact('user', 'governorates', 'personal'))->render())
@if($personal)
    <x-layouts.app :title="__('Settings')"><div class="container py-5" style="max-width:820px"><h1 class="section-title mb-4">{{ __('Settings') }}</h1>{!! $form !!}</div></x-layouts.app>
@else
    <x-layouts.dashboard :title="__('Settings')" :area="$user->isAdmin() ? 'admin' : 'vendor'"><div style="max-width:820px">{!! $form !!}</div></x-layouts.dashboard>
@endif
