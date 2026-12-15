<x-layouts.app :hero-nav="true" nav-tone="dark">
    {{-- Video hero: the gradient is the fallback when no video is installed. --}}
    <section class="hero container container-wide" aria-labelledby="hero-title">
        <div class="wishly-hero" data-nav-hero>
            @if(is_file(public_path('videos/christmas.mp4')))
                <video class="wishly-hero__video" data-hero-video muted loop playsinline preload="none" aria-hidden="true"
                       src="{{ asset('videos/christmas.mp4') }}"></video>
            @endif

            <i class="bi bi-gift wishly-hero__gift" aria-hidden="true"></i>

            <div class="wishly-hero__content">
                <p class="wishly-hero__eyebrow mb-3">{{ __('A little wish. A lot of love.') }}</p>
                <h1 class="display-hero mb-4" id="hero-title">
                    {{ __('Every wish deserves a gift.') }}
                    <span class="d-block">{{ __('Every gift tells a story.') }}</span>
                </h1>
                <p class="wishly-hero__description mb-4">
                    {{ __('Discover thoughtful gifts, share your wishlist and celebrate together with local stores across Jordan.') }}
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-gold btn-lg">
                        <i class="bi bi-gift" aria-hidden="true"></i> {{ __('Discover gifts') }}
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">{{ __('Create your wishlist') }}</a>
                    @else
                        @if(auth()->user()->isPersonal())
                            <a href="{{ route('wishlist.index') }}" class="btn btn-outline-light btn-lg">{{ __('My wishlist') }}</a>
                        @endif
                    @endguest
                </div>
            </div>

            @if(is_file(public_path('videos/christmas.mp4')))
                <button type="button" class="btn btn-icon wishly-hero__video-toggle d-none"
                        data-hero-video-toggle data-play-label="{{ __('Play background video') }}"
                        data-pause-label="{{ __('Pause background video') }}" aria-label="{{ __('Play background video') }}">
                    <i class="bi bi-play-fill" aria-hidden="true"></i>
                </button>
            @endif
        </div>

        @if($seasonal->isNotEmpty())
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                <span class="text-secondary small">{{ __('Upcoming occasions') }}:</span>
                @foreach($seasonal as $s)
                    <a class="chip" href="{{ route('products.index', ['occasion' => $s['occasion']->slug]) }}">
                        {{ $s['occasion']->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Bento: categories and the occasions people save. --}}
    <section class="page-section container container-wide" aria-labelledby="browse-title">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4" data-reveal>
            <div>
                <h2 class="section-title mb-1" id="browse-title">Find the right gift, faster</h2>
                <p class="lead-muted mb-0">Shop by what they love or by the moment you're celebrating.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-light">See all gifts <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        @php($tones = ['#fbe3e8', '#f6ead9', '#ece6f6', '#e3f0ec'])
        @php($icons = ['electronics' => 'headphones', 'fashion-accessories' => 'handbag', 'beauty-self-care' => 'flower1', 'home-decor' => 'lamp'])
        <div class="bento" data-reveal>
            @foreach($categories as $i => $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="bento-tile {{ $i === 0 ? 'span-2 row-2' : '' }}" style="background:{{ $tones[$i % 4] }}">
                    @php($img = \App\Support\ImageStore::url($category->image_path))
                    @if($i === 0 && $img)<img src="{{ $img }}" alt="" class="position-absolute top-0 end-0 h-100 opacity-75" style="width:55%;object-fit:cover;mask-image:linear-gradient(90deg,transparent,#000 40%)" loading="lazy">@endif
                    <i class="bi bi-{{ $icons[$category->slug] ?? 'gift' }} text-cherry mb-auto position-relative" aria-hidden="true"></i>
                    <span class="position-relative">
                        <span class="d-block fw-bold {{ $i === 0 ? 'fs-3' : 'fs-5' }}" style="font-family:var(--wl-font-display)">{{ $category->name }}</span>
                        <span class="text-secondary">{{ $category->products_count }} {{ Str::plural('gift', $category->products_count) }}</span>
                    </span>
                </a>
            @endforeach
            <a href="{{ route('occasions.index') }}" class="bento-tile span-2 bg-gradient-brand">
                <i class="bi bi-calendar-heart mb-auto" aria-hidden="true"></i>
                <span class="fw-bold fs-4" style="font-family:var(--wl-font-display)">Never miss a birthday again</span>
                <span class="opacity-75">Save {{ $personalOccasions->pluck('name')->take(3)->implode(', ') }} and more. Friends get a reminder 3 days before.</span>
            </a>
        </div>
    </section>

    {{-- How group gifting works, drawn as one ribbon tying the steps. --}}
    <section class="page-section bg-white border-top border-bottom" aria-labelledby="together-title">
        <div class="container container-wide">
            <div class="text-center mx-auto mb-5" style="max-width:640px" data-reveal>
                <h2 class="section-title" id="together-title">Big wish? Wrap it together.</h2>
                <p class="lead-muted mb-0">Gift Together lets friends split one gift. Each person pays their share; nobody chases anyone for money. {{ $groupGiftCount }} {{ Str::plural('gift', $groupGiftCount) }} fully funded so far.</p>
            </div>
            <ol class="ribbon-steps list-unstyled mb-0" data-reveal>
                @foreach([
                    ['heart', 'Find the wish', 'Open a friend\'s wishlist and pick the gift they saved.'],
                    ['people', 'Start Gift Together', 'Share the link. Friends join with any amount from 1 JOD.'],
                    ['graph-up-arrow', 'Watch it fill', 'Progress updates live. If the deadline passes, everyone is refunded.'],
                    ['truck', 'We deliver', 'When it is fully funded, the store prepares it and we deliver it.'],
                ] as [$icon, $head, $text])
                    <li class="ribbon-step">
                        <span class="ribbon-step__knot"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
                        <div>
                            <h3 class="h5 mb-1">{{ $head }}</h3>
                            <p class="text-secondary mb-0">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="page-section container container-wide" aria-labelledby="new-title">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4" data-reveal>
            <h2 class="section-title mb-0" id="new-title">Fresh from our stores</h2>
            <a href="{{ route('products.index') }}" class="btn btn-light">Discover more <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        @if($featured->isEmpty())
            <x-empty title="Gifts are on their way" text="Stores are adding their first gifts. Check back soon." />
        @else
            <div class="row g-3 g-lg-4" data-reveal>
                @foreach($featured as $product)
                    <div class="col-6 col-md-4 col-lg-3"><x-gift-card :product="$product" :tag="$product->category->name" /></div>
                @endforeach
            </div>
        @endif
    </section>

    @if($stores->isNotEmpty())
        <section class="page-section pt-0 container container-wide" aria-labelledby="stores-title">
            <h2 class="section-title mb-4" id="stores-title" data-reveal>Local stores, carefully chosen</h2>
            <div class="row g-3" data-reveal>
                @foreach($stores as $store)
                    <div class="col-sm-6 col-lg-3">@include('pages.public.stores._card', ['store' => $store])</div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="container container-wide" aria-label="Get started">
        <div class="aurora p-4 p-md-5 text-center" style="border-radius:var(--wl-radius-xl)" data-reveal>
            <h2 class="section-title">Your next gift starts with a wish</h2>
            <p class="lead-muted mx-auto" style="max-width:520px">Create your wishlist in a minute, follow your friends and let Wishly remind you before every special day.</p>
            <div class="d-flex justify-content-center flex-wrap gap-2">
                @guest<a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create my wishlist</a>@endguest
                <a href="{{ route('vendor.apply') }}" class="btn btn-glass btn-lg">Sell your gifts on Wishly</a>
            </div>
        </div>
    </section>
</x-layouts.app>
