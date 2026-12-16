@props(['store', 'title' => null])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head', ['title' => $title ?? __('owner.title')])
    @vite('resources/js/dashboard.js')
    <link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}">
</head>
<body>
<div class="dash owner-dashboard" data-dash>
    <aside class="dash-sidebar owner-sidebar">
        <a href="{{ route('vendor.dashboard') }}" class="owner-brand"><x-logo light :size="42" /></a>
        @php
            $links = [
                ['title', 'vendor.dashboard', 'grid'],
                ['store', 'vendor.store.edit', 'shop'],
                ['products', 'vendor.products.index', 'box-seam'],
                ['inventory', null, 'boxes'],
                ['orders', 'vendor.orders.index', 'clipboard-check'],
                ['reviews', null, 'star'],
                ['analytics', null, 'bar-chart-line'],
                ['assistant', null, 'stars'],
                ['website', null, 'globe'],
                ['subscription', 'vendor.subscription', 'credit-card'],
                ['settings', 'profile.edit', 'gear'],
            ];
        @endphp
        @foreach($links as [$label, $routeName, $icon])
            @if($routeName && ($store->isApproved() || !in_array($label, ['products', 'orders'])))
                <a class="dash-link @if(request()->routeIs($routeName === 'vendor.products.index' ? 'vendor.products.*' : $routeName)) active @endif" href="{{ route($routeName) }}" title="{{ __('owner.'.$label) }}"><i class="bi bi-{{ $icon }}"></i><span class="dash-label">{{ __('owner.'.$label) }}</span></a>
            @else
                <span class="dash-link owner-disabled" aria-disabled="true"><i class="bi bi-{{ $icon }}"></i><span class="dash-label">{{ __('owner.'.$label) }} <small>{{ __('owner.soon') }}</small></span></span>
            @endif
        @endforeach
        <div class="mt-auto">
            <a class="dash-link" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right"></i><span class="dash-label">{{ __('owner.back') }}</span></a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="dash-link w-100 border-0 bg-transparent" type="submit"><i class="bi bi-box-arrow-right"></i><span class="dash-label">{{ __('owner.logout') }}</span></button>
            </form>
        </div>
    </aside>
    <div class="dash-main owner-main">
        <header class="dash-topbar owner-topbar">
            <button type="button" class="btn btn-light d-lg-none" data-sidebar-open aria-label="{{ __('owner.toggle') }}"><i class="bi bi-list"></i></button>
            <button type="button" class="btn btn-light d-none d-lg-inline-flex" data-sidebar-collapse aria-expanded="true" aria-label="{{ __('owner.toggle') }}"><i class="bi bi-layout-sidebar"></i></button>
            <strong>{{ $title ?? __('owner.title') }}</strong>
            <div class="owner-top-actions">
                <form method="POST" action="{{ route('locale.update') }}">@csrf<input type="hidden" name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}"><button class="btn btn-light" type="submit">{{ __('owner.language') }}</button></form>
                <a href="{{ route('notifications.index') }}" class="btn btn-light" aria-label="{{ __('owner.notifications') }}"><i class="bi bi-bell"></i></a>
                <x-avatar :user="auth()->user()" :size="38" />
            </div>
        </header>
        <main>{{ $slot }}</main>
    </div>
    <div class="d-lg-none" data-sidebar-backdrop></div>
</div>
@include('partials.flash')
@include('partials.confirm-modal')
</body>
</html>
