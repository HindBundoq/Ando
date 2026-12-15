<x-layouts.auth title="Log in" heading="Welcome back" sub="Log in to see your friends' wishes and upcoming occasions.">
    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <x-field name="email" type="email" label="Email" required autofocus autocomplete="username" />
        <x-field name="password" type="password" label="Password" required autocomplete="current-password" />
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Keep me logged in</label>
            </div>
            @if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="small fw-semibold">Forgot password?</a>@endif
        </div>
        <button class="btn btn-primary w-100 btn-lg">Log in</button>
    </form>
    <p class="text-center text-secondary mt-4 mb-0">New here? <a href="{{ route('register') }}" class="fw-semibold">Create your wishlist</a></p>
</x-layouts.auth>
