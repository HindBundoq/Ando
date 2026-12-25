<footer class="site-footer storefront-footer">
    <div class="container container-wide">
        <div class="row g-4 py-5">
            <div class="col-lg-4">
                <a class="footer-brand" href="{{ route('home') }}"><x-logo light /></a>
                <p class="mt-3">{{ __('Gifts they actually wished for. Share a wishlist, remember the dates that matter and give together.') }}</p>
                <span class="footer-location"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ __('Made for Jordan') }}</span>
            </div>
            <div class="col-6 col-lg-2">
                <h2>{{ __('Explore') }}</h2>
                <ul>
                    <li><a href="{{ route('products.index') }}">{{ __('Discover gifts') }}</a></li>
                    <li><a href="{{ route('occasions.index') }}">{{ __('Occasions') }}</a></li>
                    <li><a href="{{ route('stores.index') }}">{{ __('Stores') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h2>{{ __('Your account') }}</h2>
                <ul>
                    @guest
                        <li><a href="{{ route('login') }}">{{ __('Log in') }}</a></li>
                        <li><a href="{{ route('register') }}">{{ __('Create a wishlist') }}</a></li>
                        <li><a href="{{ route('vendor.apply') }}">{{ __('merchant.join') }}</a></li>
                    @else
                        @if(auth()->user()->isPersonal())
                            <li><a href="{{ route('wishlist.index') }}">{{ __('My wishlist') }}</a></li>
                            <li><a href="{{ route('orders.index') }}">{{ __('Gifts & orders') }}</a></li>
                            <li><a href="{{ route('user-occasions.index') }}">{{ __('My occasions') }}</a></li>
                            <li><a href="{{ auth()->user()->store?->isApproved() ? route('vendor.dashboard') : route('vendor.apply') }}">{{ auth()->user()->store?->isApproved() ? __('merchant.dashboard') : __('merchant.join') }}</a></li>
                        @else
                            <li><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                        @endif
                        <li><a href="{{ route('profile.edit') }}">{{ __('Settings') }}</a></li>
                    @endguest
                </ul>
            </div>
            <div class="col-lg-3">
                <h2>{{ __('Delivering across Jordan') }}</h2>
                <p>{{ __('All 12 governorates. Recipients\' addresses stay private; senders never see them.') }}</p>
                <form method="POST" action="{{ route('locale.update') }}" class="mt-3">
                    @csrf
                    <button class="footer-language" name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}" type="submit">
                        <i class="bi bi-globe2" aria-hidden="true"></i> {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
                    </button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ now()->year }} toGift. {{ __('All rights reserved.') }}</span>
            <span>{{ __('Prices in Jordanian dinar (JOD).') }}</span>
            <button type="button" class="footer-language festive-snow-toggle" data-snow-toggle aria-pressed="false" hidden>
                <i class="bi bi-snow" aria-hidden="true"></i> {{ __('Falling snow') }}
                <span class="snow-state--on" aria-hidden="true">· {{ __('On') }}</span>
                <span class="snow-state--off" aria-hidden="true">· {{ __('Off') }}</span>
            </button>
            <a href="#main"><i class="bi bi-arrow-up" aria-hidden="true"></i> {{ __('Back to top') }}</a>
        </div>
    </div>
</footer>
