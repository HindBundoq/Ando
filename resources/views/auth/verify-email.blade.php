<x-layouts.auth title="Verify email" heading="Check your inbox" sub="We sent you a verification link. Click it to finish setting up your account.">
    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">A new link is on its way to your email.</div>
    @endif
    <div class="d-flex gap-2 flex-wrap">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn btn-primary">Send the link again</button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-light">Log out</button></form>
    </div>
</x-layouts.auth>
