{{-- One wishlist item. $owner = the viewer owns this wishlist. --}}
@php
    $product = $item->product;
    $group = $item->activeGroupGift;
    $viewer = auth()->user();
@endphp
<article class="gift-card">
    <div class="gift-card__media">
        <x-product-image :product="$product" alt="" />
        @if($item->gifted_at)
            <div class="wish-state"><span><i class="bi bi-gift-fill text-cherry" aria-hidden="true"></i> {{ __('Wish granted') }}</span></div>
        @elseif(! $product->isAvailable())
            <div class="wish-state"><span><i class="bi bi-hourglass-split" aria-hidden="true"></i> {{ __('Unavailable for now') }}</span></div>
        @endif
        @if($group)<span class="gift-card__tag glass"><i class="bi bi-people-fill text-cherry" aria-hidden="true"></i> {{ __('Gift Together') }}</span>@endif
    </div>
    <div class="gift-card__body">
        <a href="{{ route('products.show', $product) }}" class="gift-card__title">{{ __($product->name) }}</a>
        <span class="gift-card__store" dir="auto">{{ $product->store->name }}</span>
        <span class="gift-card__price"><x-money :amount="$product->price" /></span>
        @if($group)
            <div class="progress-gift mt-2" role="progressbar" aria-label="{{ __('Group gift progress') }}" aria-valuenow="{{ $group->progressPercent() }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ $group->progressPercent() }}%"></span></div>
            <span class="small text-secondary">{{ __(':percent% collected', ['percent' => $group->progressPercent()]) }}</span>
        @endif
        <div class="d-flex flex-wrap gap-2 mt-2 stretched-above">
            @if($owner)
                @unless($item->gifted_at || $group)
                    <form method="POST" action="{{ route('wishlist.destroy', $item) }}" data-confirm="{{ __('Remove :product from your wishlist?', ['product' => __($product->name)]) }}">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-light"><i class="bi bi-trash3" aria-hidden="true"></i>{{ __('Remove') }}</button>
                    </form>
                @endunless
                @if($group)<a href="{{ route('group-gifts.show', $group) }}" class="btn btn-sm btn-light">{{ __('See progress') }}</a>@endif
            @elseif($viewer?->isPersonal() && ! $item->gifted_at)
                @if($group)
                    <a href="{{ route('group-gifts.show', $group) }}" class="btn btn-sm btn-primary"><i class="bi bi-people" aria-hidden="true"></i>{{ __('Join Gift Together') }}</a>
                @elseif($product->isAvailable())
                    <a href="{{ route('gifts.create', [$product, 'item' => $item->id]) }}" class="btn btn-sm btn-primary"><i class="bi bi-gift" aria-hidden="true"></i>{{ __('Gift it') }}</a>
                    <form method="POST" action="{{ route('group-gifts.store', $item) }}" data-confirm="{{ __('Start a Gift Together for :product? Friends will have :days days to chip in.', ['product' => __($product->name), 'days' => config('wishly.group_gift.deadline_days')]) }}">@csrf
                        <button class="btn btn-sm btn-light"><i class="bi bi-people" aria-hidden="true"></i>{{ __('Gift together') }}</button>
                    </form>
                @endif
            @endif
        </div>
    </div>
</article>
