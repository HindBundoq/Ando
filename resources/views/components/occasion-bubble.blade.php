@props(['occasions'])

<details class="occasion-bubble" data-occasion-picker>
    <summary class="occasion-bubble__toggle">
        <i class="bi bi-calendar-heart" aria-hidden="true"></i>
        {{ __('Personal occasions') }}
        <i class="bi bi-chevron-down" aria-hidden="true"></i>
    </summary>
    <div class="occasion-bubble__panel">
        <input class="form-control" type="search" dir="auto" data-occasion-search
               placeholder="{{ __('Search occasions in Arabic or English') }}"
               aria-label="{{ __('Search occasions in Arabic or English') }}" autocomplete="off">
        <div class="occasion-bubble__list">
            @foreach($occasions as $occasion)
                <a class="chip" data-occasion-option
                   data-search-text="{{ $occasion->name }} {{ __($occasion->name, [], 'ar') }} {{ __($occasion->name, [], 'en') }}"
                   href="{{ route('products.index', ['occasion' => $occasion->slug]) }}">
                    {{ __($occasion->name) }}
                </a>
            @endforeach
        </div>
        <p class="small text-secondary mb-0" data-occasion-empty hidden>{{ __('No matching occasions.') }}</p>
        @if(auth()->user()?->isPersonal())
            <a class="occasion-bubble__manage" href="{{ route('user-occasions.index') }}">{{ __('Manage my occasions') }}</a>
        @elseif(auth()->guest())
            <a class="occasion-bubble__manage" href="{{ route('login') }}">{{ __('Sign in to manage your occasions') }}</a>
        @endif
    </div>
</details>
