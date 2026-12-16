<x-layouts.auth theme="signup" :title="__('Sign up')" :heading="__('Create your account')" :sub="__('Start your wishlist and make every occasion a little more special.')">
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="row g-3">
            <div class="col-sm-6"><x-field name="first_name" :label="__('First name')" required autocomplete="given-name" maxlength="50" /></div>
            <div class="col-sm-6"><x-field name="last_name" :label="__('Last name')" required autocomplete="family-name" maxlength="50" /></div>
        </div>
        <x-field name="username" :label="__('Username')" required autocomplete="username" :help="__('Your profile link: toGift/u/username')" pattern="[a-z0-9_.]+" minlength="3" maxlength="30" dir="ltr" />
        <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" maxlength="255" dir="ltr" placeholder="name@example.com" />
        <div class="row g-3">
            <div class="col-sm-6"><x-field name="password" type="password" :reveal="true" :label="__('Password')" required autocomplete="new-password" :help="__('At least 8 characters.')" minlength="8" /></div>
            <div class="col-sm-6"><x-field name="password_confirmation" type="password" :reveal="true" :label="__('Confirm password')" required autocomplete="new-password" minlength="8" /></div>
        </div>
        <button type="submit" class="btn auth-panel__submit">{{ __('Create my account') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
    </form>
    <p class="auth-panel__switch">{{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Sign in') }}</a></p>
    <p class="auth-panel__vendor">{{ __('Own a gift shop?') }} <a href="{{ route('vendor.apply') }}">{{ __('Sell on toGift') }}</a></p>
</x-layouts.auth>
