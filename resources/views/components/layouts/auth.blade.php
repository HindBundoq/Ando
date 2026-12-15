@props(['title' => null, 'heading', 'sub' => null, 'wide' => false, 'theme' => null])
@php($themed = in_array($theme, ['signin', 'signup'], true))
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head', ['title' => $title ?? $heading])
</head>
<body class="{{ $themed ? 'auth-screen auth-screen--'.$theme : 'aurora' }} min-vh-100 d-flex flex-column">
    <a href="#main" class="skip-link">{{ __('Skip to content') }}</a>
    @if($themed)
        @php
            $photo = collect(['webp', 'jpg', 'png'])
                ->map(fn ($extension) => 'images/auth/'.$theme.'.'.$extension)
                ->first(fn ($path) => is_file(public_path($path)));
        @endphp
        @if($photo)
            <img class="auth-screen__photo" src="{{ asset($photo) }}" alt="" fetchpriority="high">
        @endif
        <header class="auth-screen__header">
            <a href="{{ route('home') }}" aria-label="{{ __('Wishly home') }}"><x-logo light /></a>
            <div class="auth-screen__links">
                <a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> {{ __('Home') }}</a>
                <form method="POST" action="{{ route('locale.update') }}">
                    @csrf
                    <button type="submit" name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}" aria-label="{{ __('Language') }}">
                        <i class="bi bi-globe2" aria-hidden="true"></i> {{ app()->getLocale() === 'ar' ? 'EN' : 'العربية' }}
                    </button>
                </form>
            </div>
        </header>
        <main id="main" class="auth-screen__main flex-grow-1">
            <div class="auth-panel">
                <h1>{{ $heading }}</h1>
                @if($sub)<p class="auth-panel__intro">{{ $sub }}</p>@endif
                {{ $slot }}
            </div>
        </main>
    @else
        {{-- Preserve the existing layout for vendor applications and password recovery. --}}
        <main id="main" class="flex-grow-1 d-flex align-items-center py-5">
            <div class="container" style="max-width:{{ $wide ? '820px' : '480px' }}">
                <a href="{{ route('home') }}" class="d-inline-block mb-4" aria-label="{{ __('Wishly home') }}"><x-logo /></a>
                <div class="glass p-4 p-md-5 page-enter">
                    <h1 class="h3 mb-1">{{ $heading }}</h1>
                    @if($sub)<p class="text-secondary mb-4">{{ $sub }}</p>@endif
                    {{ $slot }}
                </div>
            </div>
        </main>
    @endif
    @include('partials.flash')
</body>
</html>
