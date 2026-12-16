<x-layouts.auth theme="signin" :title="__('Sign in')" :heading="__('Welcome back')" :sub="__('Sign in to discover wishes and celebrate with the people you love.')">
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <x-field name="email" type="email" :label="__('Email')" required autocomplete="username" dir="ltr" placeholder="name@example.com" />
        <x-field name="password" type="password" :reveal="true" :label="__('Password')" required autocomplete="current-password" :placeholder="__('Enter your password')" />

        <div class="auth-panel__options">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                <label class="form-check-label" for="remember">{{ __('Keep me logged in') }}</label>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
            @endif
        </div>

        <button type="submit" class="btn auth-panel__submit">{{ __('Sign in') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
    </form>
    <p class="auth-panel__switch">{{ __('New here?') }} <a href="{{ route('register') }}">{{ __('Create an account') }}</a></p>
</x-layouts.auth>
