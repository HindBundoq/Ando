<x-layouts.auth title="Confirm password" heading="Confirm your password" sub="This is a secure area. Please confirm your password to continue.">
    <form method="POST" action="{{ route('password.confirm') }}" novalidate>
        @csrf
        <x-field name="password" type="password" label="Password" required autocomplete="current-password" />
        <button class="btn btn-primary w-100">Confirm</button>
    </form>
</x-layouts.auth>
