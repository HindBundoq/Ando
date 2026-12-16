<x-layouts.app :title="__('Stores')" :hero-nav="true" nav-tone="dark">
    <x-catalog-hero :title="__('Discover local stores')" :subtitle="__('Independent gift shops across Jordan, each one reviewed by our team.')" media="images/stores/hero" />
    <div class="container container-wide storefront-page">
        <form class="store-search-bar" method="GET" action="{{ route('stores.index') }}">
            <div>
                <label for="store-query" class="form-label">{{ __('Search stores') }}</label>
                <input class="form-control" type="search" id="store-query" name="q" maxlength="80" dir="auto" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Store name') }}">
            </div>
            <div>
                <label for="store-location" class="form-label">{{ __('Governorate') }}</label>
                <select class="form-select" id="store-location" name="governorate">
                    <option value="">{{ __('All governorates') }}</option>
                    @foreach($governorates as $governorate)
                        <option value="{{ $governorate }}" @selected(($filters['governorate'] ?? '') === $governorate)>{{ __($governorate) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn discover-apply"><i class="bi bi-search" aria-hidden="true"></i> {{ __('Search') }}</button>
            <a href="{{ route('stores.index') }}" class="btn discover-clear">{{ __('Clear all') }}</a>
        </form>
        @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
        <div class="catalog-heading">
            <h2>{{ __('Stores on toGift') }}</h2>
            <span>{{ __(':count stores found', ['count' => $stores->total()]) }}</span>
        </div>
        @if($stores->isEmpty())
            <x-empty icon="shop" :title="__('No matching stores')" :text="__('Try another search or governorate.')" />
        @else
            <div class="row g-3 g-lg-4">
                @foreach($stores as $store)
                    <div class="col-sm-6 col-lg-4">@include('pages.public.stores._card', ['store' => $store])</div>
                @endforeach
            </div>
            <x-catalog-pagination :items="$stores" />
        @endif
    </div>
</x-layouts.app>
