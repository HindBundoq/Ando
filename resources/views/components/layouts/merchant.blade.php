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
            <a class="merchant-brand" href="{{ route('vendor.apply', ['lang' => $locale]) }}" aria-label="{{ __('merchant.brand') }}"><x-logo :size="36" /></a>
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
                @if(auth()->guest() && !request()->routeIs('vendor.login'))
                    <a class="merchant-button merchant-button--primary" href="{{ route('vendor.login') }}">{{ __('merchant.owner_login') }}</a>
                @endif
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
