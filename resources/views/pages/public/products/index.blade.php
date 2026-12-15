<x-layouts.app :title="__('Discover gifts')" :hero-nav="true" nav-tone="dark">
    <section class="discover-hero" data-nav-hero aria-labelledby="discover-title">
        @php
            $heroImage = collect(['images/discover/hero.webp', 'images/discover/hero.jpg', 'images/discover/hero.png'])
                ->first(fn ($path) => is_file(public_path($path)));
        @endphp
        @if($heroImage)
            <img class="discover-hero__photo" src="{{ asset($heroImage) }}" alt="" fetchpriority="high">
        @endif
        <div class="container container-wide discover-hero__content">
            <p class="discover-hero__eyebrow">{{ __('Made for someone special') }}</p>
            <h1 id="discover-title">{{ __('Find a gift they will love.') }}</h1>
            <p>{{ __('Explore thoughtful gifts from local stores across Jordan.') }}</p>
            <div class="discover-search" role="search">
                <label class="visually-hidden" for="discover-q">{{ __('Search gifts') }}</label>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input form="discover-filters" id="discover-q" name="q" type="search" dir="auto" maxlength="80"
                       value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Search a gift or store') }}">
                <button form="discover-filters" type="submit" class="btn">{{ __('Search') }}</button>
            </div>
        </div>
    </section>

    <div class="container container-wide discover-page">
        <nav class="discover-categories" aria-label="{{ __('Categories') }}">
            <a class="discover-category {{ empty($filters['category']) ? 'is-active' : '' }}"
               href="{{ route('products.index', collect($filters)->except('category')->all()) }}">{{ __('All gifts') }}</a>
            @foreach($categories as $category)
                <a class="discover-category {{ ($filters['category'] ?? '') === $category->slug ? 'is-active' : '' }}"
                   href="{{ route('products.index', array_merge($filters, ['category' => $category->slug])) }}"
                   @if(($filters['category'] ?? '') === $category->slug) aria-current="true" @endif>
                    {{ __($category->name) }}
                </a>
            @endforeach
        </nav>

        <div class="row g-4 g-xl-5">
            <aside class="col-lg-3">
                <details class="discover-filter-panel" open>
                    <summary>
                        <span><i class="bi bi-sliders" aria-hidden="true"></i> {{ __('Filters') }}</span>
                        <i class="bi bi-chevron-down" aria-hidden="true"></i>
                    </summary>

                    <form id="discover-filters" method="GET" action="{{ route('products.index') }}">
                        <input type="hidden" name="category" value="{{ $filters['category'] ?? '' }}">
                        @if($errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                            </div>
                        @endif

                        <div class="discover-filter-group">
                            <label for="discover-occasion" class="form-label">{{ __('Occasion') }}</label>
                            <select name="occasion" id="discover-occasion" class="form-select">
                                <option value="">{{ __('Any occasion') }}</option>
                                @foreach($occasions as $occasion)
                                    <option value="{{ $occasion->slug }}" @selected(($filters['occasion'] ?? '') === $occasion->slug)>{{ __($occasion->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="discover-filter-group">
                            <label for="discover-store" class="form-label">{{ __('Store') }}</label>
                            <select name="store" id="discover-store" class="form-select">
                                <option value="">{{ __('Any store') }}</option>
                                @foreach($stores as $store)
                                    <option value="{{ $store->slug }}" @selected(($filters['store'] ?? '') === $store->slug)>{{ $store->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <fieldset class="discover-filter-group">
                            <legend class="form-label fs-6">{{ __('Price (JOD)') }}</legend>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="small" for="discover-min">{{ __('Min') }}</label>
                                    <input id="discover-min" type="number" name="min" min="0" step="0.001" value="{{ $filters['min'] ?? '' }}" class="form-control" placeholder="0">
                                </div>
                                <div class="col-6">
                                    <label class="small" for="discover-max">{{ __('Max') }}</label>
                                    <input id="discover-max" type="number" name="max" min="0" step="0.001" value="{{ $filters['max'] ?? '' }}" class="form-control" placeholder="100">
                                </div>
                            </div>
                            <div class="discover-budget-links">
                                @foreach([[0, 20, 'Under 20 JOD'], [20, 50, '20–50 JOD'], [50, null, '50+ JOD']] as [$min, $max, $label])
                                    <a class="chip" href="{{ route('products.index', array_merge($filters, ['min' => $min, 'max' => $max])) }}">{{ __($label) }}</a>
                                @endforeach
                            </div>
                        </fieldset>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn discover-apply">{{ __('Apply filters') }}</button>
                            <a href="{{ route('products.index') }}" class="btn discover-clear">{{ __('Clear all') }}</a>
                        </div>
                    </form>
                </details>
            </aside>

            <section class="col-lg-9" aria-labelledby="discover-results-title">
                <div class="discover-results-heading">
                    <div>
                        <h2 id="discover-results-title">{{ __('Discover gifts') }}</h2>
                        <p class="mb-0">{{ __(':count gifts found', ['count' => $products->total()]) }}</p>
                    </div>
                    <div class="discover-sort">
                        <label for="discover-sort">{{ __('Sort by') }}</label>
                        <select id="discover-sort" name="sort" form="discover-filters" class="form-select" onchange="this.form.requestSubmit()">
                            <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>{{ __('Newest') }}</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>{{ __('Price: low to high') }}</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>{{ __('Price: high to low') }}</option>
                        </select>
                    </div>
                </div>

                @if($products->isEmpty())
                    <x-empty icon="search-heart" :title="__('No gifts match those filters')" :text="__('Try another occasion or widen the price range.')">
                        <a href="{{ route('products.index') }}" class="btn discover-apply">{{ __('Show all gifts') }}</a>
                    </x-empty>
                @else
                    <div class="row g-3 g-xl-4">
                        @foreach($products as $product)
                            <div class="col-6 col-md-4">
                                <x-discover-card :product="$product" :wished="in_array($product->id, $wishedIds)" />
                            </div>
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <nav class="discover-pagination" aria-label="{{ __('Pagination') }}">
                            @if($products->previousPageUrl())
                                <a href="{{ $products->previousPageUrl() }}" class="btn discover-clear">{{ __('Previous') }}</a>
                            @endif
                            <span>{{ __('Page :current of :last', ['current' => $products->currentPage(), 'last' => $products->lastPage()]) }}</span>
                            @if($products->nextPageUrl())
                                <a href="{{ $products->nextPageUrl() }}" class="btn discover-clear">{{ __('Next') }}</a>
                            @endif
                        </nav>
                    @endif
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
