<x-layouts.app :title="__($product->name)" :description="Str::limit($product->description, 150)" :hero-nav="true" nav-tone="dark">
    @php($user = auth()->user())
    @php($available = $product->isAvailable())
    <x-catalog-hero :title="__('A gift for someone special')" media="images/products/hero">
        <a class="catalog-hero__link" href="{{ route('products.index') }}">{{ __('Discover gifts') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </x-catalog-hero>
    <div class="container container-wide storefront-page product-detail">
        <nav aria-label="{{ __('Breadcrumb') }}" class="mb-4">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">{{ __('Discover') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ __($product->category->name) }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __($product->name) }}</li>
            </ol>
        </nav>
        <div class="row g-4 g-lg-5">
            <div class="col-lg-6">
                <div class="product-detail__photo"><x-product-image :product="$product" /></div>
            </div>
            <div class="col-lg-6">
                <a class="product-detail__seller" href="{{ route('stores.show', $product->store) }}"><i class="bi bi-shop" aria-hidden="true"></i> {{ $product->store->name }}</a>
                <h2 class="product-detail__name">{{ __($product->name) }}</h2>
                @if($rating !== null)
                    <p class="product-detail__rating"><i class="bi bi-star-fill" aria-hidden="true"></i> {{ number_format($rating, 1) }} / 5 · {{ __(':count reviews', ['count' => $reviews->count()]) }}</p>
                @else
                    <p class="text-secondary">{{ __('Not rated yet') }}</p>
                @endif
                <div class="product-detail__price"><x-money :amount="$product->price" /></div>
                <p class="text-secondary small">+ <x-money :amount="config('wishly.delivery_fee')" /> {{ __('delivery across Jordan') }}</p>
                @if($available)
                    <p class="product-stock"><i class="bi bi-check-circle" aria-hidden="true"></i> {{ $product->stock <= 5 ? __('Only :count left', ['count' => $product->stock]) : __('In stock') }}</p>
                @else
                    <p class="product-stock is-unavailable">{{ __('This gift is currently unavailable.') }}</p>
                @endif

                <div class="product-detail__actions">
                    @if($available)
                        <a class="btn btn-outline-secondary" href="{{ route('gift-comparison.index', ['products' => [$product->id]]) }}">{{ __('Compare gifts') }}</a>
                    @endif
                    @if($user?->isPersonal())
                        @if($available)
                            <a class="btn discover-apply" href="{{ route('gifts.create', $product) }}"><i class="bi bi-gift" aria-hidden="true"></i> {{ __('Send as a gift') }}</a>
                        @endif
                        @if($onWishlist)
                            <a href="{{ route('wishlist.index') }}" class="btn discover-clear"><i class="bi bi-heart-fill text-cherry" aria-hidden="true"></i> {{ __('On your wishlist') }}</a>
                        @elseif($available)
                            <form method="POST" action="{{ route('wishlist.store', $product) }}">@csrf
                                <button type="submit" class="btn discover-clear"><i class="bi bi-heart" aria-hidden="true"></i> {{ __('Add to wishlist') }}</button>
                            </form>
                        @endif
                    @elseif(!$user)
                        <a href="{{ route('register') }}" class="btn discover-apply">{{ __('Join to wish or gift') }}</a>
                    @endif
                </div>
                <div class="product-detail__benefits">
                    <span><i class="bi bi-truck" aria-hidden="true"></i> {{ __('Delivering across Jordan') }}</span>
                    <span><i class="bi bi-shield-lock" aria-hidden="true"></i> {{ __('Recipient address stays private') }}</span>
                </div>
                <section class="product-detail__description">
                    <h3>{{ __('About this gift') }}</h3>
                    <p>{{ $product->description }}</p>
                    @if($product->occasions->isNotEmpty())
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($product->occasions as $occasion)
                                <a class="chip" href="{{ route('products.index', ['occasion' => $occasion->slug]) }}">{{ __($occasion->name) }}</a>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
        <section class="storefront-section" aria-labelledby="reviews-title">
            <div class="catalog-heading"><h2 id="reviews-title">{{ __('What recipients say') }}</h2><span>{{ __(':count reviews', ['count' => $reviews->count()]) }}</span></div>
            @forelse($reviews as $review)
                <article class="product-review">
                    <x-avatar :user="$review->user" :size="40" />
                    <div>
                        <strong>{{ $review->user->first_name }}</strong>
                        <span class="product-review__rating" aria-label="{{ __('Rated :rating out of 5', ['rating' => $review->rating]) }}">
                            @for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}" aria-hidden="true"></i>@endfor
                        </span>
                        <p class="text-secondary small mb-1">{{ $review->created_at->locale(app()->getLocale())->diffForHumans() }}</p>
                        @if($review->comment)<p class="mb-0">{{ $review->comment }}</p>@endif
                    </div>
                </article>
            @empty
                <p class="text-secondary">{{ __('No reviews yet. Reviews come from people who received this gift.') }}</p>
            @endforelse
        </section>
        @if($related->isNotEmpty())
            <section class="storefront-section" aria-labelledby="related-title">
                <div class="catalog-heading"><h2 id="related-title">{{ __('You might also like') }}</h2></div>
                <div class="row g-3 g-lg-4">
                    @foreach($related as $item)
                        <div class="col-6 col-md-4 col-lg-3"><x-discover-card :product="$item" :wished="in_array($item->id, $wishedIds)" /></div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
