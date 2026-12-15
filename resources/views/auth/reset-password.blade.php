<x-layouts.auth title="Choose a new password" heading="Choose a new password">
    <form method="POST" action="{{ route('password.store') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" type="email" label="Email" :value="$request->email" required autocomplete="username" />
        <x-field name="password" type="password" label="New password" required autocomplete="new-password" />
        <x-field name="password_confirmation" type="password" label="Confirm new password" required autocomplete="new-password" />
        <button class="btn btn-primary w-100">Save new password</button>
    </form>
</x-layouts.auth>
