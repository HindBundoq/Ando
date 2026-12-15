<x-layouts.app :title="__('Occasions')" :hero-nav="true" nav-tone="dark">
    {{-- Seasonal highlight with the shared transparent navigation. --}}
    <section class="occasion-page-hero" data-nav-hero aria-labelledby="occasion-page-title">
        @php
            $heroPhoto = 'images/occasions/hero.webp';
            if (!is_file(public_path($heroPhoto)) && $highlight) {
                $heroPhoto = 'images/occasions/'.$highlight->slug.'.webp';
            }
        @endphp
        @if(is_file(public_path($heroPhoto)))
            <div class="occasion-page-hero__art">
                <img src="{{ asset($heroPhoto) }}" alt="" fetchpriority="high">
            </div>
        @endif
        <div class="container container-wide occasion-page-hero__content">
            <p class="occasion-page-hero__eyebrow">{{ __('A gift for every moment') }}</p>
            <h1 id="occasion-page-title">{{ __('Occasions worth celebrating') }}</h1>
            <p class="occasion-page-hero__description">{{ __('Find the perfect gift for every season and every special person in Jordan.') }}</p>

            @if($highlight)
                <div class="occasion-feature-label">
                    <i class="bi bi-calendar-heart" aria-hidden="true"></i>
                    <span>{{ __($highlight->name) }}</span>
                    @if($daysUntil !== null)
                        <span class="occasion-feature-label__date">
                            {{ $daysUntil === 0 ? __('Today!') : __('In :days days', ['days' => $daysUntil]) }}
                        </span>
                    @endif
                </div>
                <a class="btn occasion-page-cta" href="{{ route('products.index', ['occasion' => $highlight->slug]) }}">
                    {{ __('Explore seasonal gifts') }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            @endif
        </div>
    </section>

    <div class="container container-wide occasion-page">
        {{-- Every approved public occasion stays accessible in one scrollable row. --}}
        @if($public->isNotEmpty())
            <section class="occasion-page-section" aria-labelledby="occasion-browse-title">
                <div class="mb-3">
                    <p class="home-kicker mb-1">{{ __('Make it memorable') }}</p>
                    <h2 class="section-title mb-1" id="occasion-browse-title">{{ __('Shop by occasion') }}</h2>
                    <p class="text-secondary mb-0">{{ __('Choose an occasion to see matching gifts and stores.') }}</p>
                </div>

                <div class="occasion-carousel" data-occasion-carousel>
                    <div class="occasion-carousel__controls">
                        <button class="btn btn-icon occasion-carousel__button" type="button" data-occasion-prev aria-label="{{ __('Previous occasions') }}">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button class="btn btn-icon occasion-carousel__button" type="button" data-occasion-pause
                                data-play-label="{{ __('Play occasions') }}" data-pause-label="{{ __('Pause occasions') }}"
                                aria-label="{{ __('Pause occasions') }}">
                            <i class="bi bi-pause-fill" aria-hidden="true"></i>
                        </button>
                        <button class="btn btn-icon occasion-carousel__button" type="button" data-occasion-next aria-label="{{ __('Next occasions') }}">
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="home-season-row occasion-page-track" data-occasion-track tabindex="0" role="region" aria-label="{{ __('All occasions') }}">
                        @foreach($public as $occasion)
                            <a class="home-season-card {{ $selected?->id === $occasion->id ? 'is-selected' : '' }}"
                               href="{{ route('occasions.index', ['season' => $occasion->slug]) }}#occasion-gifts"
                               @if($selected?->id === $occasion->id) aria-current="true" @endif>
                                <span class="home-season-card__media"><x-occasion-art :occasion="$occasion" /></span>
                                <span class="home-season-card__name">{{ __($occasion->name) }}</span>
                                <span class="occasion-card-count">{{ $occasion->products_count }} {{ __('gifts') }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Real gift selection for the active occasion. --}}
        <section id="occasion-gifts" class="occasion-page-section home-products" aria-labelledby="occasion-gifts-title">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="home-kicker mb-1">{{ __('Thoughtfully chosen') }}</p>
                    <h2 class="section-title mb-1" id="occasion-gifts-title">
                        {{ $selected ? __('Gift picks for :occasion', ['occasion' => __($selected->name)]) : __('Gifts worth giving') }}
                    </h2>
                    <p class="text-secondary mb-0">{{ __('Discover gifts available from local stores.') }}</p>
                </div>
                <a class="fw-semibold" href="{{ route('products.index', $selected ? ['occasion' => $selected->slug] : []) }}">
                    {{ __('View all gifts') }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            @if($gifts->isNotEmpty())
                <div class="row g-3 g-lg-4">
                    @foreach($gifts as $product)
                        <div class="col-6 col-lg-3"><x-gift-card :product="$product" /></div>
                    @endforeach
                </div>
            @else
                <div class="occasion-no-gifts">
                    <i class="bi bi-gift" aria-hidden="true"></i>
                    <p class="mb-0">{{ __('No gifts have been listed for this occasion yet.') }}</p>
                </div>
                @if($latest->isNotEmpty())
                    <h3 class="h5 mt-4 mb-3">{{ __('Other gifts to explore') }}</h3>
                    <div class="row g-3 g-lg-4">
                        @foreach($latest as $product)
                            <div class="col-6 col-lg-3"><x-gift-card :product="$product" /></div>
                        @endforeach
                    </div>
                @endif
            @endif

            <div class="occasion-budget mt-4">
                <span class="fw-bold">{{ __('Shop by budget') }}</span>
                @foreach([[null, 20, 'Under 20 JOD'], [20, 50, '20–50 JOD'], [50, null, '50+ JOD']] as [$min, $max, $label])
                    <a class="chip" href="{{ route('products.index', array_filter(['occasion' => $selected?->slug, 'min' => $min, 'max' => $max], fn ($value) => $value !== null)) }}">
                        {{ __($label) }}
                    </a>
                @endforeach
            </div>
        </section>

        @if($stores->isNotEmpty())
            <section class="occasion-page-section" aria-labelledby="occasion-stores-title">
                <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
                    <div>
                        <p class="home-kicker mb-1">{{ __('Made close to home') }}</p>
                        <h2 class="section-title mb-0" id="occasion-stores-title">{{ __('Stores for this occasion') }}</h2>
                    </div>
                    <a class="fw-semibold" href="{{ route('stores.index') }}">{{ __('All stores') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="row g-3">
                    @foreach($stores as $store)
                        <div class="col-sm-6 col-lg-3">
                            @include('pages.public.stores._card', ['store' => $store])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</x-layouts.app>
