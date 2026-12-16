@props(['product', 'tag' => null, 'showWish' => true])
<article {{ $attributes->merge(['class' => 'gift-card']) }}>
    <div class="gift-card__media">
        <x-product-image :product="$product" alt="" />
        <span class="gift-card__ribbon"></span>
        @if($tag)<span class="gift-card__tag glass">{{ $tag }}</span>@endif
        @if($showWish && auth()->user()?->isPersonal())
            <form method="POST" action="{{ route('wishlist.store', $product) }}" class="gift-card__wish">
                @csrf
                <button class="btn btn-glass btn-icon" aria-label="{{ __('Add :product to my wishlist', ['product' => __($product->name)]) }}" title="{{ __('Add to wishlist') }}"><i class="bi bi-heart"></i></button>
            </form>
        @endif
    </div>
    <div class="gift-card__body">
        <a href="{{ route('products.show', $product) }}" class="gift-card__title">{{ __($product->name) }}</a>
        <span class="gift-card__store">{{ $product->store->name }}</span>
        <span class="gift-card__price"><x-money :amount="$product->price" /></span>
    </div>
</article>
