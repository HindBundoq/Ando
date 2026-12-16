<x-layouts.app :title="__('My wishlist')">
    @php($user = auth()->user())
    <div class="container container-wide account-page account-wishlist">
        <section class="account-hero account-wishlist__hero" aria-labelledby="wishlist-title">
            <div class="account-hero__content">
                <h1 id="wishlist-title"><i class="bi bi-heart-fill" aria-hidden="true"></i> {{ __('My wishlist') }}</h1>
                <p>{{ __('Save the gifts you love and share your wishes with the people who know you best.') }}</p>
                <div class="account-actions">
                    <a href="{{ route('products.index') }}" class="btn account-btn account-btn--red"><i class="bi bi-plus-lg" aria-hidden="true"></i>{{ __('Discover gifts') }}</a>
                    <a href="{{ route('profiles.show', $user) }}" class="btn account-btn account-btn--light"><i class="bi bi-person-circle" aria-hidden="true"></i>{{ __('View my profile link') }}</a>
                </div>
            </div>
            <div class="account-hero__capacity">
                <div class="account-capacity__top">
                    <span>{{ __('Wishlist capacity') }}</span>
                    <strong><bdi>{{ $activeCount }} / {{ $limit }}</bdi></strong>
                </div>
                <div class="progress-gift account-capacity__bar" role="progressbar" aria-label="{{ __('Wishlist capacity') }}" aria-valuenow="{{ $activeCount }}" aria-valuemin="0" aria-valuemax="{{ $limit }}"><span style="width:{{ min(100, $activeCount / max(1, $limit) * 100) }}%"></span></div>
                <span class="account-capacity__note">{{ __(':count of :limit wishes', ['count' => $activeCount, 'limit' => $limit]) }}</span>
            </div>
        </section>

        <section class="account-panel account-wishlist__controls" aria-labelledby="wishlist-privacy-title">
            <div class="account-wishlist__share">
                <span class="account-icon"><i class="bi bi-link-45deg" aria-hidden="true"></i></span>
                <div>
                    <h2 class="account-small-heading" id="wishlist-privacy-title">{{ __('Share your wishlist') }}</h2>
                    <a class="account-profile-url" href="{{ route('profiles.show', $user) }}" dir="ltr">{{ route('profiles.show', $user) }}</a>
                </div>
            </div>
            <form method="POST" action="{{ route('wishlist.visibility') }}" class="account-privacy">
                @csrf @method('PATCH')
                <label for="wishlist_visibility"><i class="bi bi-shield-lock" aria-hidden="true"></i> {{ __('Who can see it') }}</label>
                <select id="wishlist_visibility" name="wishlist_visibility" class="form-select" onchange="this.form.submit()">
                    <option value="public" @selected($user->wishlist_visibility === 'public')>{{ __('Anyone with the link') }}</option>
                    <option value="followers" @selected($user->wishlist_visibility === 'followers')>{{ __('Followers only') }}</option>
                </select>
                <noscript><button class="btn account-btn account-btn--green">{{ __('Save') }}</button></noscript>
            </form>
        </section>

        <section class="account-wishlist__items" aria-labelledby="saved-gifts-title">
            <div class="account-section-head">
                <h2 class="account-heading mb-0" id="saved-gifts-title">{{ __('Saved gifts') }}</h2>
                <a href="{{ route('products.index') }}" class="account-text-link">{{ __('Add more gifts') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            @if($items->isEmpty())
                <x-empty class="account-empty account-empty--wishlist" icon="heart" :title="__('Your wishlist is empty')" :text="__('Browse gifts and tap the heart on anything you\'d love to receive.')">
                    <a href="{{ route('products.index') }}" class="btn account-btn account-btn--green"><i class="bi bi-gift" aria-hidden="true"></i>{{ __('Discover gifts') }}</a>
                </x-empty>
            @else
                <div class="row g-3 g-lg-4">
                    @foreach($items as $item)
                        <div class="col-6 col-md-4 col-xl-3">@include('pages.user._wish-card', ['item' => $item, 'owner' => true])</div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
