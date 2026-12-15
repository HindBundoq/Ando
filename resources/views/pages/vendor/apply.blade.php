<x-layouts.auth title="Sell on Wishly" heading="Sell your gifts on Wishly" sub="Reach people who already know what their friends want. Free for {{ config('wishly.subscription.trial_days') }} days after approval, then {{ config('wishly.subscription.price') }} JOD a month." :wide="true">
    <form method="POST" action="{{ route('vendor.apply.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        <h2 class="h6 text-cherry mt-2">Your account</h2>
        <div class="row g-2">
            <div class="col-sm-6"><x-field name="first_name" label="First name" required autocomplete="given-name" /></div>
            <div class="col-sm-6"><x-field name="last_name" label="Last name" required autocomplete="family-name" /></div>
            <div class="col-12"><x-field name="email" type="email" label="Business email" required autocomplete="email" /></div>
            <div class="col-sm-6"><x-field name="password" type="password" label="Password" required autocomplete="new-password" /></div>
            <div class="col-sm-6"><x-field name="password_confirmation" type="password" label="Confirm password" required autocomplete="new-password" /></div>
        </div>
        <h2 class="h6 text-cherry mt-3">Your store</h2>
        <x-field name="store_name" label="Store name" required />
        <x-field name="description" type="textarea" label="What do you sell?" rows="3" maxlength="2000" />
        <div class="row g-2">
            <div class="col-sm-6"><x-field name="phone" type="tel" label="Store phone" required placeholder="+962 6 XXX XXXX" /></div>
            <div class="col-sm-6">
                <x-field name="governorate" type="select" label="Governorate" required>
                    <option value="">Choose…</option>
                    @foreach($governorates as $g)<option @selected(old('governorate') === $g)>{{ $g }}</option>@endforeach
                </x-field>
            </div>
        </div>
        <x-field name="address" label="Store address" required />
        <div class="row g-2">
            <div class="col-sm-6"><x-field name="logo" type="file" label="Logo" accept="image/jpeg,image/png,image/webp" help="Optional. Up to 2 MB." /></div>
            <div class="col-sm-6"><x-field name="document" type="file" label="Commercial registration" accept=".pdf,image/jpeg,image/png" help="PDF or image, up to 5 MB. Only our team sees it." /></div>
        </div>
        <button class="btn btn-primary btn-lg w-100 mt-2">Submit application</button>
        <p class="small text-secondary text-center mt-3 mb-0">We review every store, usually within two working days.</p>
    </form>
</x-layouts.auth>
