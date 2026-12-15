<x-layouts.app :hero-nav="true" nav-tone="dark">
    {{-- Video hero: the gradient is the fallback when no video is installed. --}}
    <section class="hero" aria-labelledby="hero-title">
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
                    <a href="{{ route('products.index') }}" class="btn btn-hero-primary btn-lg">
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

    </section>

    {{-- All active occasions, with compact scrollable rows. --}}
    @if($publicOccasions->isNotEmpty() || $personalOccasions->isNotEmpty())
        <section class="home-section container container-wide" aria-labelledby="occasion-title">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="home-kicker mb-1">{{ __('Make it memorable') }}</p>
                    <h2 class="section-title mb-0" id="occasion-title">{{ __('Shop by occasion') }}</h2>
                </div>
                <a href="{{ route('occasions.index') }}" class="fw-semibold">{{ __('All occasions') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>

            @foreach([['Public & seasonal occasions', $publicOccasions], ['Personal occasions', $personalOccasions]] as [$label, $items])
                @if($items->isNotEmpty())
                    <div class="occasion-group">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <h3 class="h6 mb-0">{{ __($label) }}</h3>
                            <span class="small text-secondary">{{ $items->count() }} {{ __('occasions') }}</span>
                        </div>
                        <div class="home-occasion-track" tabindex="0" role="region" aria-label="{{ __($label) }}">
                            @foreach($items as $occasion)
                                @php($image = \App\Support\ImageStore::url($occasion->image_path))
                                @php($icon = match ($occasion->slug) {
                                    'ramadan', 'eid-al-fitr', 'eid-al-adha', 'islamic-new-year', 'mawlid', 'isra-and-miraj', 'hajj-return', 'umrah-return' => 'moon-stars',
                                    'christmas', 'christmas-eve', 'orthodox-christmas' => 'tree',
                                    'easter', 'orthodox-easter', 'palm-sunday' => 'flower1',
                                    'independence-day', 'jordanian-flag-day' => 'flag',
                                    'graduation', 'tawjihi-success', 'academic-achievement', 'teachers-day' => 'mortarboard',
                                    'birthday' => 'cake2',
                                    'wedding', 'wedding-anniversary', 'engagement', 'henna-night', 'valentines-day' => 'heart',
                                    'housewarming' => 'house-heart',
                                    'new-baby', 'baby-shower', 'aqiqah' => 'balloon-heart',
                                    'new-job', 'promotion', 'retirement', 'labour-day' => 'briefcase',
                                    'new-business' => 'shop',
                                    'mothers-day', 'fathers-day', 'womens-day' => 'people',
                                    default => 'gift',
                                })
                                <a class="home-occasion" href="{{ route('products.index', ['occasion' => $occasion->slug]) }}">
                                    <span class="home-occasion__media">
                                        @if($image)
                                            <img src="{{ $image }}" alt="" loading="lazy">
                                        @else
                                            <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                                        @endif
                                    </span>
                                    <span>{{ __($occasion->name) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </section>
    @endif

    <section class="home-section home-products container container-wide" aria-labelledby="new-title">
        <div class="d-flex justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="home-kicker mb-1">{{ __('Thoughtfully chosen') }}</p>
                <h2 class="section-title mb-0" id="new-title">{{ __('Gifts worth giving') }}</h2>
            </div>
            <a href="{{ route('products.index') }}" class="fw-semibold">{{ __('View all gifts') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </div>
        @if($featured->isEmpty())
            <x-empty :title="__('Gifts are on their way')" :text="__('Check back soon.')" />
        @else
            <div class="row g-3 g-lg-4">
                @foreach($featured->take(4) as $product)
                    <div class="col-6 col-lg-3"><x-gift-card :product="$product" :tag="$product->category->name" /></div>
                @endforeach
            </div>
        @endif

        <div class="row g-2 mt-4">
            @foreach($categories as $category)
                <div class="col-6 col-lg-3">
                    <a class="home-category" href="{{ route('products.index', ['category' => $category->slug]) }}">
                        <span>{{ $category->name }}</span><i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="home-section home-together" aria-labelledby="together-title">
        <div class="container container-wide">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <p class="home-kicker mb-2">{{ __('Better together') }}</p>
                    <h2 class="section-title" id="together-title">{{ __('One gift. Many hearts.') }}</h2>
                    <p class="mb-0">{{ __('Bring friends together to fund a gift someone truly wishes for.') }}</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach([
                            ['heart', 'Choose a wish', 'Pick a gift from a wishlist.'],
                            ['people', 'Invite friends', 'Share the link and contribute.'],
                            ['gift', 'Make their day', 'We prepare and deliver the funded gift.'],
                        ] as [$icon, $label, $description])
                            <div class="col-sm-4 home-step">
                                <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                                <h3 class="h6 text-white mt-3">{{ __($label) }}</h3>
                                <p class="small mb-0">{{ __($description) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($stores->isNotEmpty())
        <section class="home-section container container-wide" aria-labelledby="stores-title">
            <div class="d-flex align-items-end justify-content-between gap-3 mb-4">
                <div>
                    <p class="home-kicker mb-1">{{ __('Made close to home') }}</p>
                    <h2 class="section-title mb-0" id="stores-title">{{ __('Discover local stores') }}</h2>
                </div>
                <a href="{{ route('stores.index') }}" class="fw-semibold">{{ __('All stores') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="row g-3">
                @foreach($stores as $store)
                    <div class="col-sm-6 col-lg-3">@include('pages.public.stores._card', ['store' => $store])</div>
                @endforeach
            </div>
        </section>
    @endif

    @guest
        <section class="container container-wide">
            <div class="home-vendor d-flex flex-wrap justify-content-between align-items-center gap-4">
                <div>
                    <h2 class="section-title">{{ __('Own a store in Jordan?') }}</h2>
                    <p class="mb-0">{{ __('Bring your gifts to the people who are looking for them.') }}</p>
                </div>
                <a href="{{ route('vendor.apply') }}" class="btn btn-light">{{ __('Sell on Wishly') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
        </section>
    @endguest
</x-layouts.app>
