<x-layouts.app :title="$store->name">
    @php($logo = \App\Support\ImageStore::url($store->logo_path))
    <section class="aurora py-5">
        <div class="container container-wide d-flex flex-wrap align-items-center gap-4">
            @if($logo)
                <img src="{{ $logo }}" alt="" width="96" height="96" class="rounded-4 object-fit-cover shadow-sm">
            @else
                <span class="avatar" style="width:96px;height:96px;font-size:2.2rem;border-radius:1.4rem">{{ mb_substr($store->name, 0, 1) }}</span>
            @endif
            <div class="flex-grow-1" style="min-width:0">
                <h1 class="section-title mb-1">{{ $store->name }}</h1>
                <p class="text-secondary mb-2"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $store->governorate }} · <i class="bi bi-patch-check-fill text-cherry" aria-hidden="true"></i> Verified by Wishly</p>
                @if($store->description)<p class="mb-0" style="max-width:70ch">{{ $store->description }}</p>@endif
            </div>
        </div>
    </section>
    <div class="container container-wide py-5">
        @if(! $store->canSell())
            <x-empty icon="pause-circle" title="This store is taking a short break" text="Its gifts will be back soon." />
        @elseif($products->isEmpty())
            <x-empty title="No gifts yet" text="This store is preparing its first gifts." />
        @else
            <div class="row g-3 g-lg-4">
                @foreach($products as $product)
                    <div class="col-6 col-md-4 col-lg-3"><x-gift-card :product="$product" :tag="$product->category->name" /></div>
                @endforeach
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </div>
</x-layouts.app>
