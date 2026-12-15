@php($logo = \App\Support\ImageStore::url($store->logo_path))
<a href="{{ route('stores.show', $store) }}" class="surface d-flex align-items-center gap-3 p-3 text-decoration-none text-body h-100 gift-card" style="flex-direction:row">
    @if($logo)
        <img src="{{ $logo }}" alt="" width="56" height="56" class="rounded-4 object-fit-cover flex-shrink-0" loading="lazy">
    @else
        <span class="avatar rounded-4" style="width:56px;height:56px;font-size:1.3rem;border-radius:1rem!important">{{ mb_substr($store->name, 0, 1) }}</span>
    @endif
    <span class="min-w-0">
        <span class="d-block fw-bold text-truncate" style="font-family:var(--wl-font-display)">{{ $store->name }}</span>
        <span class="small text-secondary"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $store->governorate }} · {{ $store->products_count ?? $store->products()->count() }} gifts</span>
    </span>
</a>
