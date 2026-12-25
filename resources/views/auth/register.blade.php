<x-layouts.auth theme="signup" :title="__('Sign up')" :heading="__('Create your account')" :sub="__('Start your wishlist and make every occasion a little more special.')">
    <form id="registration-form" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="row g-3">
            <div class="col-sm-6"><x-field name="first_name" :label="__('First name')" required autocomplete="given-name" maxlength="50" /></div>
            <div class="col-sm-6"><x-field name="last_name" :label="__('Last name')" required autocomplete="family-name" maxlength="50" /></div>
        </div>
        <x-field name="username" :label="__('Username').' (3-25)'" required autocomplete="username" pattern="[a-z0-9_.]+" minlength="3" maxlength="25" dir="ltr" />
        <div class="form-text mb-2" id="username-preview-wrap" hidden>
            <strong>{{ __('Your personal profile link') }}</strong>
            <div>{{ __('Share this link so others can visit your profile.') }}</div>
            <div dir="ltr" style="overflow-wrap:anywhere" id="username-preview"></div>
        </div>
        <div class="form-text mb-3" id="username-status" role="status" aria-live="polite"></div>
        <x-field name="email" type="email" :label="__('Email')" required autocomplete="email" maxlength="255" dir="ltr" placeholder="name@example.com" />
        <div class="row g-3">
            <div class="col-sm-6"><x-field name="password" type="password" :reveal="true" :label="__('Password')" required autocomplete="new-password" minlength="8" /></div>
            <div class="col-sm-6"><x-field name="password_confirmation" type="password" :reveal="true" :label="__('Confirm password')" required autocomplete="new-password" minlength="8" /></div>
        </div>
        <div class="mb-3" id="password-strength">
            <div class="form-label">{{ __('Required password conditions') }}</div>
            <ul class="list-unstyled small mb-2" aria-live="polite">
                <li class="mb-1" data-password-rule="length"><i class="bi bi-circle me-2" aria-hidden="true"></i><span>{{ __('At least 8 characters') }}</span><span class="visually-hidden" data-rule-status></span></li>
                <li class="mb-1" data-password-rule="upper"><i class="bi bi-circle me-2" aria-hidden="true"></i><span>{{ __('One uppercase English letter') }}</span><span class="visually-hidden" data-rule-status></span></li>
                <li class="mb-1" data-password-rule="lower"><i class="bi bi-circle me-2" aria-hidden="true"></i><span>{{ __('One lowercase English letter') }}</span><span class="visually-hidden" data-rule-status></span></li>
                <li class="mb-1" data-password-rule="number"><i class="bi bi-circle me-2" aria-hidden="true"></i><span>{{ __('One number') }}</span><span class="visually-hidden" data-rule-status></span></li>
                <li class="mb-1" data-password-rule="symbol"><i class="bi bi-circle me-2" aria-hidden="true"></i><span>{{ __('One special character') }}</span><span class="visually-hidden" data-rule-status></span></li>
            </ul>
        </div>
        <button type="submit" class="btn auth-panel__submit">{{ __('Create my account') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
    </form>
    <p class="auth-panel__switch">{{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Sign in') }}</a></p>
    <p class="auth-panel__vendor">{{ __('Own a gift shop?') }} <a href="{{ route('vendor.apply') }}">{{ __('Sell on toGift') }}</a></p>
    <script>
    (() => {
        const form = document.getElementById('registration-form');
        const username = form.elements.username;
        const password = form.elements.password;
        const confirmation = form.elements.password_confirmation;
        const status = document.getElementById('username-status');
        const preview = document.getElementById('username-preview');
        const messages = {{ Illuminate\Support\Js::from([
            'required' => __('This field is required.'),
            'email' => __('Enter a valid email address.'),
            'username' => __('Use 3–25 English letters, numbers, dots or underscores. Spaces become underscores.'),
            'length' => __('Check the required field length.'),
            'match' => __('Passwords do not match.'),
            'checking' => __('Checking username…'),
            'available' => __('Username is available.'),
            'taken' => __('Username is already taken.'),
            'unavailable' => __('Availability could not be checked. You can still submit.'),
            'passwordRules' => __('Meet all password requirements.'),
            'met' => __('Requirement met'),
            'unmet' => __('Requirement not met'),
        ]) }};
        const endpoint = {{ Illuminate\Support\Js::from(route('register.username-availability')) }};
        const profile = {{ Illuminate\Support\Js::from(url('/u')) }};
        let timer, pending, revision = 0;
        const normalize = value => value.trim().replace(/\s+/gu, '_').toLowerCase();
        function checkUsername() {
            clearTimeout(timer);
            pending?.abort();
            const current = ++revision;
            const value = normalize(username.value);
            const valid = /^[a-z0-9_.]{3,25}$/.test(value);
            document.getElementById('username-preview-wrap').hidden = !valid;
            preview.textContent = valid ? profile + '/' + value : '';
            status.textContent = '';
            if (!/^[a-z0-9_.]{3,25}$/.test(value)) return;
            status.textContent = messages.checking;
            timer = setTimeout(async () => {
                pending = new AbortController();
                try {
                    const url = new URL(endpoint);
                    url.searchParams.set('username', value);
                    const response = await fetch(url, {signal: pending.signal, headers: {'Accept': 'application/json'}, cache: 'no-store'});
                    if (!response.ok) throw new Error('availability');
                    const data = await response.json();
                    if (current === revision) status.textContent = data.available ? messages.available : messages.taken;
                } catch (error) {
                    if (current === revision && error.name !== 'AbortError') status.textContent = messages.unavailable;
                }
            }, 400);
        }
        function passwordRules(value) {
            return {length: Array.from(value).length >= 8, upper: /[A-Z]/.test(value), lower: /[a-z]/.test(value), number: /[0-9]/.test(value), symbol: /[^\p{L}\p{N}\s]/u.test(value)};
        }
        function strength() {
            const rules = passwordRules(password.value);
            document.querySelectorAll('[data-password-rule]').forEach(row => {
                const met = rules[row.dataset.passwordRule];
                row.querySelector('i').className = 'bi me-2 ' + (met ? 'bi-check-circle-fill' : 'bi-circle');
                row.style.color = met ? '#a7efb5' : '';
                row.querySelector('[data-rule-status]').textContent = ' — ' + (met ? messages.met : messages.unmet);
            });
        }
        function errorFor(input) {
            if (input.validity.valueMissing) return messages.required;
            if (input === username && !/^[a-z0-9_.]{3,25}$/.test(input.value)) return messages.username;
            if (input.validity.typeMismatch) return messages.email;
            if (input.validity.tooShort || input.validity.tooLong) return messages.length;
            if (input === password && !Object.values(passwordRules(input.value)).every(Boolean)) return messages.passwordRules;
            if (input === confirmation && input.value !== password.value) return messages.match;
            return '';
        }
        const fields = [...form.querySelectorAll('input:not([type=hidden])')];
        function showError(input, message) {
            let error = document.getElementById(input.id + '-client-error');
            if (!error) {
                error = document.createElement('div');
                error.id = input.id + '-client-error';
                error.className = 'invalid-feedback d-block';
                error.setAttribute('role', 'alert');
                input.closest('.mb-3').append(error);
                input.setAttribute('aria-describedby', [input.getAttribute('aria-describedby'), error.id].filter(Boolean).join(' '));
            }
            error.textContent = message;
            input.classList.toggle('is-invalid', Boolean(message));
            input.setAttribute('aria-invalid', String(Boolean(message)));
        }
        username.addEventListener('input', checkUsername);
        username.addEventListener('blur', () => { username.value = normalize(username.value); });
        password.addEventListener('input', strength);
        fields.forEach(input => input.addEventListener('input', () => {
            if (document.getElementById(input.id + '-client-error')) showError(input, '');
        }));
        form.addEventListener('submit', event => {
            username.value = normalize(username.value);
            let firstInvalid;
            fields.forEach(input => {
                const message = errorFor(input);
                showError(input, message);
                if (message && !firstInvalid) firstInvalid = input;
            });
            if (firstInvalid) { event.preventDefault(); firstInvalid.focus(); }
        });
        form.noValidate = true;
        checkUsername();
        strength();
    })();
    </script>
</x-layouts.auth>
