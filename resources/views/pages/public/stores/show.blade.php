<x-layouts.app :title="$store->name" :hero-nav="true" nav-tone="dark">
    @php($logo = \App\Support\ImageStore::url($store->logo_path))
    <x-catalog-hero :title="$store->name" media="images/stores/hero">
        <div class="store-identity">
            @if($logo)
                <img class="store-identity__logo" src="{{ $logo }}" alt="{{ $store->name }}">
            @else
                <span class="store-identity__logo store-initial">{{ mb_substr($store->name, 0, 1) }}</span>
            @endif
            <span><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ __($store->governorate) }}<br>
                <i class="bi bi-patch-check-fill" aria-hidden="true"></i> {{ __('Verified by toGift') }}
            </span>
        </div>
    </x-catalog-hero>
    <div class="container container-wide storefront-page">
        <a href="{{ route('stores.index') }}" class="store-back">{{ __('All stores') }}</a>
        @if(auth()->user()?->isPersonal() && $store->owner?->is_active)
            <a class="btn btn-glass mb-3" href="{{ route('store-messages.show', $store) }}"><i class="bi bi-chat-dots" aria-hidden="true"></i> {{ __('Message store') }}</a>
        @endif
        @if($store->description)
            <section class="store-about">
                <h2>{{ __('About the store') }}</h2>
                <p>{{ $store->description }}</p>
            </section>
        @endif
        @if(!$store->canSell())
            <x-empty icon="pause-circle" :title="__('This store is taking a short break')" :text="__('Its gifts will be back soon.')" />
        @else
            <section aria-labelledby="store-products">
                <div class="catalog-heading">
                    <h2 id="store-products">{{ __('Gifts from this store') }}</h2>
                    <span>{{ __(':count gifts found', ['count' => $products->total()]) }}</span>
                </div>
                <form class="store-search-bar" method="GET" action="{{ route('stores.show', $store) }}">
                    <div>
                        <label for="store-gifts-query" class="form-label">{{ __('Search gifts') }}</label>
                        <input type="search" name="q" id="store-gifts-query" maxlength="80" dir="auto" class="form-control" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Search gifts') }}">
                    </div>
                    <div>
                        <label for="store-gifts-sort" class="form-label">{{ __('Sort by') }}</label>
                        <select name="sort" class="form-select" id="store-gifts-sort">
                            <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>{{ __('Newest') }}</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>{{ __('Price: low to high') }}</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>{{ __('Price: high to low') }}</option>
                        </select>
                    </div>
                    <button class="btn discover-apply" type="submit">{{ __('Apply filters') }}</button>
                    <a class="btn discover-clear" href="{{ route('stores.show', $store) }}">{{ __('Clear all') }}</a>
                </form>
                @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
                @if($products->isEmpty())
                    <x-empty :title="__('No gifts match those filters')" :text="__('Try another search.')" />
                @else
                    <div class="row g-3 g-lg-4">
                        @foreach($products as $product)
                            <div class="col-6 col-md-4 col-lg-3"><x-discover-card :product="$product" :wished="in_array($product->id, $wishedIds)" /></div>
                        @endforeach
                    </div>
                    <x-catalog-pagination :items="$products" />
                @endif
            </section>
        @endif
    </div>
</x-layouts.app>
