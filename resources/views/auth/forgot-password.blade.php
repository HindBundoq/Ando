<x-layouts.auth title="Reset password" heading="Forgot your password?" sub="Enter your email and we'll send you a link to choose a new one.">
    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <x-field name="email" type="email" label="Email" required autofocus />
        <button class="btn btn-primary w-100">Email me a reset link</button>
    </form>
    <p class="text-center mt-4 mb-0"><a href="{{ route('login') }}" class="fw-semibold">Back to log in</a></p>
</x-layouts.auth>
