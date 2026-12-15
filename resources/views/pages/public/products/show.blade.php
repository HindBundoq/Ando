<x-layouts.app :title="$product->name" :description="Str::limit($product->description, 150)">
    @php($user = auth()->user())
    @php($available = $product->isAvailable())
    <div class="container container-wide py-5">
        <nav aria-label="Breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Discover</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
        <div class="row g-4 g-lg-5">
            <div class="col-lg-6">
                <div class="gift-card__media" style="border-radius:var(--wl-radius-xl);aspect-ratio:1">
                    <x-product-image :product="$product" />
                </div>
            </div>
            <div class="col-lg-6">
                <a href="{{ route('stores.show', $product->store) }}" class="chip mb-3"><i class="bi bi-shop" aria-hidden="true"></i>{{ $product->store->name }}</a>
                <h1 class="display-font fw-bold mb-2" style="font-size:clamp(1.8rem,3.5vw,2.6rem)">{{ $product->name }}</h1>
                @if($reviews->isNotEmpty())
                    <p class="mb-3" aria-label="Rated {{ number_format($rating, 1) }} out of 5">
                        @for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= round($rating) ? '-fill' : '' }} text-warning" aria-hidden="true"></i>@endfor
                        <span class="text-secondary ms-1">{{ number_format($rating, 1) }} · {{ $reviews->count() }} {{ Str::plural('review', $reviews->count()) }}</span>
                    </p>
                @endif
                <p class="fs-2 fw-bold text-cherry mb-1"><x-money :amount="$product->price" /></p>
                <p class="text-secondary small mb-4">+ <x-money :amount="config('wishly.delivery_fee')" /> delivery anywhere in Jordan</p>

                @if(! $available)
                    <div class="alert alert-warning"><i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>This gift is currently unavailable.</div>
                @elseif($product->stock <= 5)
                    <p class="text-warning fw-semibold small"><i class="bi bi-lightning-charge" aria-hidden="true"></i> Only {{ $product->stock }} left</p>
                @endif

                <div class="d-flex flex-wrap gap-2 mb-4">
                    @if($user?->isPersonal())
                        @if($available)
                            <a href="{{ route('gifts.create', $product) }}" class="btn btn-primary btn-lg"><i class="bi bi-gift" aria-hidden="true"></i>Send as a gift</a>
                        @endif
                        @if($onWishlist)
                            <a href="{{ route('wishlist.index') }}" class="btn btn-light btn-lg"><i class="bi bi-heart-fill text-cherry" aria-hidden="true"></i>On your wishlist</a>
                        @else
                            <form method="POST" action="{{ route('wishlist.store', $product) }}">@csrf
                                <button class="btn btn-light btn-lg"><i class="bi bi-heart" aria-hidden="true"></i>Add to my wishlist</button>
                            </form>
                        @endif
                    @elseif(! $user)
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Join to wish or gift</a>
                    @endif
                </div>

                <h2 class="h6">About this gift</h2>
                <p class="text-secondary" style="white-space:pre-line">{{ $product->description }}</p>
                @if($product->occasions->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($product->occasions as $o)
                            <a href="{{ route('products.index', ['occasion' => $o->slug]) }}" class="chip"><i class="bi bi-calendar-heart" aria-hidden="true"></i>{{ $o->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <section class="mt-5" aria-labelledby="reviews-title">
            <h2 class="h4" id="reviews-title">What recipients say</h2>
            @forelse($reviews as $review)
                <article class="surface p-3 mb-2 d-flex gap-3">
                    <x-avatar :user="$review->user" :size="40" />
                    <div>
                        <p class="mb-1"><strong>{{ $review->user->first_name }}</strong>
                            <span class="ms-1" aria-label="{{ $review->rating }} out of 5">@for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning small" aria-hidden="true"></i>@endfor</span>
                            <span class="text-secondary small ms-1">{{ $review->created_at->diffForHumans() }}</span></p>
                        @if($review->comment)<p class="mb-0">{{ $review->comment }}</p>@endif
                    </div>
                </article>
            @empty
                <p class="text-secondary">No reviews yet. Reviews come from people who received this gift.</p>
            @endforelse
        </section>

        @if($related->isNotEmpty())
            <section class="mt-5" aria-labelledby="related-title">
                <h2 class="h4 mb-3" id="related-title">You might also like</h2>
                <div class="row g-3">
                    @foreach($related as $r)<div class="col-6 col-lg-3"><x-gift-card :product="$r" /></div>@endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
