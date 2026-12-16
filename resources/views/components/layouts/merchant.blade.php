@props(['locale' => 'ar', 'title' => null, 'landing' => false])
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head', ['title' => $title])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/merchant.css') }}">
</head>
<body class="merchant-shell">
    <a class="skip-link" href="#merchant-main">{{ __('merchant.skip') }}</a>
    <header class="merchant-header">
        <nav class="merchant-container merchant-nav" aria-label="{{ __('merchant.home') }}">
            <a class="merchant-brand" href="{{ route('vendor.apply', ['lang' => $locale]) }}" aria-label="Wishly">
                <svg width="36" height="36" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
                    <rect x="5" y="19" width="38" height="25" rx="6" fill="currentColor"/>
                    <rect x="2" y="14" width="44" height="9" rx="4" fill="currentColor"/>
                    <path d="M24 15C8 15 7 2 16 4c4 1 7 7 8 11C25 11 28 5 32 4c9-2 8 11-8 11Z" fill="currentColor"/>
                    <path d="M24 38 15 30c-5-6 4-11 9-5 5-6 14-1 9 5Z" fill="#fff"/>
                </svg><span>{{ __('merchant.brand') }}</span>
            </a>
            <div class="merchant-navlinks">
                <a href="{{ route('home') }}">{{ __('merchant.home') }}</a>
                @if($landing)
                    <a href="#merchant-features">{{ __('merchant.features') }}</a>
                    <a href="#merchant-steps">{{ __('merchant.steps') }}</a>
                    <a href="#merchant-faq">{{ __('merchant.faq') }}</a>
                @endif
            </div>
            <div class="merchant-nav-actions">
                <a class="merchant-language" href="{{ request()->fullUrlWithQuery(['lang' => $locale === 'ar' ? 'en' : 'ar']) }}" lang="{{ $locale === 'ar' ? 'en' : 'ar' }}"><i class="bi bi-globe" aria-hidden="true"></i> {{ __('merchant.switch') }}</a>
                @guest
                    <a class="merchant-button merchant-button--primary" href="{{ route('login') }}">{{ __('merchant.login') }}</a>
                @endguest
            </div>
        </nav>
    </header>
    <main id="merchant-main" tabindex="-1">{{ $slot }}</main>
    <footer class="merchant-container merchant-footer">
        <span>&copy; {{ now()->year }} {{ __('merchant.brand') }}</span>
        <a href="{{ route('home') }}">{{ __('merchant.home') }}</a>
    </footer>
</body>
</html>
