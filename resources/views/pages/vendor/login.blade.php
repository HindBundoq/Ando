<x-layouts.merchant :locale="$locale" :title="__('merchant.owner_login')">
    <section class="merchant-container merchant-hero-grid merchant-login">
        <div class="merchant-card merchant-form merchant-login-panel">
            <h1>{{ __('merchant.owner_login') }}</h1>
            <p class="mb-3">{{ __('merchant.owner_login_desc') }}</p>
            <form method="POST" action="{{ route('vendor.login.store') }}">
                @csrf
                <x-field name="email" type="email" :label="__('merchant.email')" required autocomplete="username" dir="ltr" placeholder="name@gmail.com" />
                <x-field name="password" type="password" :label="__('merchant.password')" :reveal="true" required autocomplete="current-password" />
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <label class="d-flex gap-2 align-items-center"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> {{ __('merchant.remember') }}</label>
                    <a href="{{ route('password.request') }}">{{ __('merchant.forgot') }}</a>
                </div>
                <button class="merchant-button merchant-button--primary w-100" type="submit">{{ __('merchant.signin') }}</button>
            </form>
            <p class="mt-3">{{ __('merchant.owner_login_note') }}</p>
            <p class="mt-3">{{ __('merchant.no_account') }} <a class="merchant-back" href="{{ route('register') }}">{{ __('merchant.create_account') }}</a></p>
            <a class="merchant-back" href="{{ route('login') }}">{{ __('merchant.personal_login') }}</a>
        </div>
        <div class="merchant-hero-copy merchant-login-story">
            <span class="merchant-eyebrow"><i class="bi bi-shop" aria-hidden="true"></i> {{ __('merchant.eyebrow') }}</span>
            <h1>{{ __('merchant.headline') }}</h1>
            <p>{{ __('merchant.lead') }}</p>
            <a class="merchant-button merchant-button--outline" href="{{ route('vendor.apply') }}">{{ __('merchant.join') }}</a>
            <div class="merchant-login-gifts" aria-hidden="true">
                <span class="merchant-login-gift gift-rose"><span class="gift-bow"></span></span>
                <span class="merchant-login-gift gift-green"><span class="gift-bow"></span></span>
                <span class="merchant-login-gift gift-ivory"><span class="gift-bow"></span></span>
                <i class="bi bi-stars merchant-login-sparkle"></i>
            </div>
        </div>
    </section>
</x-layouts.merchant>
