<x-layouts.app title="Occasions">
    <div class="container container-wide py-5">
        <h1 class="section-title">Occasions worth celebrating</h1>
        <p class="lead-muted mb-4">Coming up across Jordan, sorted by date.</p>
        <div class="row g-3 mb-5">
            @foreach($public as $o)
                @php($next = $o->nextDate())
                @php($img = \App\Support\ImageStore::url($o->image_path))
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('products.index', ['occasion' => $o->slug]) }}" class="occasion-tile" style="background:var(--wl-gradient)">
                        @if($img)<img src="{{ $img }}" alt="" loading="lazy">@endif
                        <span>
                            <span class="d-block fs-5">{{ $o->name }}</span>
                            <span class="small fw-semibold opacity-75">@if($next){{ $next->format('j M Y') }} · {{ $o->products_count }} gifts @else {{ $o->products_count }} gifts @endif</span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
        <h2 class="h3">Personal moments</h2>
        <p class="text-secondary">Save these to your profile and your followers get a reminder 3 days before.</p>
        <div class="d-flex flex-wrap gap-2">
            @foreach($personal as $o)
                <a href="{{ route('products.index', ['occasion' => $o->slug]) }}" class="chip"><i class="bi bi-calendar-heart" aria-hidden="true"></i>{{ $o->name }} <span class="text-secondary">{{ $o->products_count }}</span></a>
            @endforeach
        </div>
    </div>
</x-layouts.app>
