<section class="surface p-3 p-md-4 mb-4">
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" data-auto-image>
    @csrf @method('PATCH')
    <input type="hidden" name="settings_section" value="avatar">
        <div class="d-flex align-items-center gap-3 mb-3">
            <x-avatar :user="$user" :size="72" />
            <div class="flex-grow-1"><x-field name="avatar" type="file" :label="__('Photo')" accept="image/jpeg,image/png,image/webp" :help="__('JPG, PNG or WebP, up to 2 MB.')" /></div>
        </div>
        @if($user->avatar_path)
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remove_avatar" id="remove_avatar" value="1" @checked(old('remove_avatar'))>
                <label class="form-check-label" for="remove_avatar">{{ __('Remove profile photo') }}</label>
            </div>
        @endif
    <button class="btn btn-primary mb-3">{{ __('Save settings') }}</button>
</form>
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" data-auto-image>
    @csrf @method('PATCH')
    <input type="hidden" name="settings_section" value="cover">
            @if($user->cover_path)
                <img src="{{ \App\Support\ImageStore::url($user->cover_path) }}" alt="" class="w-100 rounded-3 mb-2" style="height:140px;object-fit:cover">
                <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_cover" id="remove_cover" value="1"><label class="form-check-label" for="remove_cover">{{ __('Remove cover photo') }}</label></div>
            @endif
            <x-field name="cover" type="file" :label="__('Cover photo')" accept="image/jpeg,image/png,image/webp" :help="__('JPG, PNG or WebP, up to 4 MB.')" />
    <button class="btn btn-primary mb-3">{{ __('Save settings') }}</button>
</form>
</section>
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="d-grid gap-4">
    @csrf @method('PATCH')
    <input type="hidden" name="settings_section" value="profile">
    <section class="surface p-3 p-md-4" aria-labelledby="s-profile">
        <h2 class="h5 mb-3" id="s-profile">{{ __('Profile') }}</h2>
        <div class="row g-2">
            <div class="col-sm-6"><x-field name="first_name" :label="__('First name')" :value="$user->first_name" required autocomplete="given-name" /></div>
            <div class="col-sm-6"><x-field name="last_name" :label="__('Last name')" :value="$user->last_name" required autocomplete="family-name" /></div>
            <div class="col-sm-6"><x-field name="username" :label="__('Username')" :value="$user->username" required /></div>
            <div class="col-sm-6"><x-field name="email" type="email" :label="__('Email')" :value="$user->email" required autocomplete="email" /></div>
        </div>
        @if($personal)<x-field name="bio" type="textarea" :label="__('Bio')" :value="$user->bio" rows="2" maxlength="300" :placeholder="__('A line about you and what you love')" />@endif
        <button class="btn btn-primary">{{ __('Save settings') }}</button>
    </section>
</form>
    @if($personal)
        <form method="POST" action="{{ route('profile.update') }}" class="surface p-3 p-md-4 mt-4" aria-labelledby="s-delivery">
            @csrf @method('PATCH')
            <input type="hidden" name="settings_section" value="delivery">
            <h2 class="h5 mb-1" id="s-delivery">{{ __('Delivery details') }}</h2>
            <p class="small text-secondary">{{ __('Needed to receive gifts. Only our delivery team sees these; friends and stores never do.') }}</p>
            <div class="row g-2">
                <div class="col-sm-6"><x-field name="phone" type="tel" :label="__('Phone')" :value="$user->phone" autocomplete="tel" placeholder="+962 7X XXX XXXX" /></div>
                <div class="col-sm-6">
                    <x-field name="governorate" type="select" :label="__('Governorate')">
                        <option value="">{{ __('Choose…') }}</option>
                        @foreach($governorates as $g)<option value="{{ $g }}" @selected(old('governorate', $user->governorate) === $g)>{{ __($g) }}</option>@endforeach
                    </x-field>
                </div>
            </div>
            <x-field name="address" :label="__('Address')" :value="$user->address" autocomplete="street-address" :placeholder="__('Area, street, building, floor')" />
            <button class="btn btn-primary">{{ __('Save settings') }}</button>
        </form>
        <form method="POST" action="{{ route('profile.update') }}" class="surface p-3 p-md-4 mt-4" aria-labelledby="s-privacy">
            @csrf @method('PATCH')
            <input type="hidden" name="settings_section" value="privacy">
            <h2 class="h5 mb-3" id="s-privacy">{{ __('Privacy & reminders') }}</h2>
            <x-field name="wishlist_visibility" type="select" :label="__('Who can see my wishlist')">
                <option value="public" @selected(old('wishlist_visibility', $user->wishlist_visibility) === 'public')>{{ __('Anyone with the link') }}</option>
                <option value="followers" @selected(old('wishlist_visibility', $user->wishlist_visibility) === 'followers')>{{ __('Only my followers') }}</option>
            </x-field>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="occasion_reminders" name="occasion_reminders" value="1" @checked($user->occasion_reminders)>
                <label class="form-check-label" for="occasion_reminders">{{ __('Remind me about my friends\' occasions, and send a monthly digest') }}</label>
            </div>
            <button class="btn btn-primary mt-3">{{ __('Save settings') }}</button>
        </form>
    @endif
<section class="surface p-3 p-md-4 mt-4" aria-labelledby="s-password">
    <h2 class="h5 mb-3" id="s-password">{{ __('Change password') }}</h2>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf @method('PUT')
        <x-field name="current_password" type="password" :label="__('Current password')" autocomplete="current-password" />
        <div class="row g-2">
            <div class="col-sm-6"><x-field name="password" type="password" :label="__('New password')" autocomplete="new-password" /></div>
            <div class="col-sm-6"><x-field name="password_confirmation" type="password" :label="__('Confirm new password')" autocomplete="new-password" /></div>
        </div>
        <button class="btn btn-light">{{ __('Update password') }}</button>
    </form>
</section>

<script>
document.querySelectorAll('form[data-auto-image]').forEach(form => {
    form.addEventListener('change', event => {
        if (event.target.type === 'file' && event.target.files.length) form.requestSubmit();
    });
});
</script>
