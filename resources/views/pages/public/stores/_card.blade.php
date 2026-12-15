@php($logo = \App\Support\ImageStore::url($store->logo_path))
<a class="storefront-store-card" href="{{ route('stores.show', $store) }}">
    <div class="storefront-store-card__top">
        @if($logo)
            <img src="{{ $logo }}" alt="" width="72" height="72" loading="lazy">
        @else
            <span class="store-initial">{{ mb_substr($store->name, 0, 1) }}</span>
        @endif
        <span class="storefront-store-card__verified"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> {{ __('Verified') }}</span>
    </div>
    <h3>{{ $store->name }}</h3>
    <span class="storefront-store-card__location"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ __($store->governorate) }}</span>
    @if($store->description)<p>{{ Str::limit($store->description, 105) }}</p>@endif
    <div class="storefront-store-card__bottom">
        <span>{{ __(':count gifts found', ['count' => $store->products_count ?? $store->products()->available()->count()]) }}</span>
        <span>{{ __('Visit store') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
    </div>
</a>
