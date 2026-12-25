@props(['product', 'wished' => false])

<article class="discover-card">
    <x-festive-gift-ribbon />
    <div class="discover-card__media">
        <a href="{{ route('products.show', $product) }}" class="discover-card__image" aria-label="{{ __($product->name) }}">
            <x-product-image :product="$product" />
        </a>

        @if(auth()->user()?->isPersonal())
            @if($wished)
                <a class="discover-card__wish is-wished" href="{{ route('wishlist.index') }}" aria-label="{{ __('On your wishlist') }}" title="{{ __('On your wishlist') }}">
                    <i class="bi bi-heart-fill" aria-hidden="true"></i>
                </a>
            @else
                <form method="POST" action="{{ route('wishlist.store', $product) }}" class="discover-card__wish-form">
                    @csrf
                    <button type="submit" class="discover-card__wish" aria-label="{{ __('Add :product to my wishlist', ['product' => __($product->name)]) }}" title="{{ __('Add to wishlist') }}">
                        <i class="bi bi-heart" aria-hidden="true"></i>
                    </button>
                </form>
            @endif
        @elseif(auth()->guest())
            <a class="discover-card__wish" href="{{ route('login') }}" aria-label="{{ __('Sign in to save gifts') }}" title="{{ __('Sign in to save gifts') }}">
                <i class="bi bi-heart" aria-hidden="true"></i>
            </a>
        @endif
    </div>

    <div class="discover-card__body">
        <a class="discover-card__store" href="{{ route('stores.show', $product->store) }}">{{ $product->store->name }}</a>
        <h3 class="discover-card__title">
            <a href="{{ route('products.show', $product) }}">{{ __($product->name) }}</a>
        </h3>
        <p class="discover-card__category">{{ __($product->category->name) }}</p>
        <div class="discover-card__meta">
            <x-money :amount="$product->price" class="discover-card__price" />
            @if($product->rating !== null)
                <span class="discover-card__rating" aria-label="{{ __('Rated :rating out of 5', ['rating' => number_format($product->rating, 1)]) }}">
                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                    <span>{{ number_format($product->rating, 1) }}</span>
                    <span class="text-secondary">({{ $product->approved_reviews_count }})</span>
                </span>
            @else
                <span class="discover-card__unrated">{{ __('Not rated yet') }}</span>
            @endif
        </div>
    </div>
</article>
