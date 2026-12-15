<x-layouts.auth title="Join Wishly" heading="Start your wishlist" sub="It's free. Add the gifts you'd love and let friends surprise you.">
    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="row g-2">
            <div class="col-sm-6"><x-field name="first_name" label="First name" required autofocus autocomplete="given-name" /></div>
            <div class="col-sm-6"><x-field name="last_name" label="Last name" required autocomplete="family-name" /></div>
        </div>
        <x-field name="username" label="Username" required autocomplete="username" help="Your profile link: wishly/u/username" pattern="[a-z0-9_.]+" />
        <x-field name="email" type="email" label="Email" required autocomplete="email" />
        <x-field name="password" type="password" label="Password" required autocomplete="new-password" help="At least 8 characters." />
        <x-field name="password_confirmation" type="password" label="Confirm password" required autocomplete="new-password" />
        <button class="btn btn-primary w-100 btn-lg mt-2">Create my account</button>
    </form>
    <p class="text-center text-secondary mt-4 mb-1">Already have an account? <a href="{{ route('login') }}" class="fw-semibold">Log in</a></p>
    <p class="text-center small text-secondary mb-0">Own a gift shop? <a href="{{ route('vendor.apply') }}">Sell on Wishly</a></p>
</x-layouts.auth>
