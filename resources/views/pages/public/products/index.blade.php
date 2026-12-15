<x-layouts.app title="Discover gifts">
    <div class="container container-wide py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h1 class="section-title mb-1">Discover gifts</h1>
                <p class="lead-muted mb-0">{{ $products->total() }} {{ Str::plural('gift', $products->total()) }} from stores across Jordan</p>
            </div>
            <form method="GET" class="d-flex gap-2 flex-grow-1" style="max-width:420px" role="search">
                @foreach(collect($filters)->except(['q', 'page']) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                <label for="q" class="visually-hidden">Search gifts</label>
                <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Search a gift or store">
                <button class="btn btn-primary btn-icon flex-shrink-0" aria-label="Search"><i class="bi bi-search" aria-hidden="true"></i></button>
            </form>
        </div>

        <div class="d-flex gap-2 flex-wrap mb-3" aria-label="Categories">
            <a href="{{ route('products.index', collect($filters)->except(['category', 'page'])->all()) }}" class="chip {{ empty($filters['category']) ? 'active' : '' }}">All</a>
            @foreach($categories as $c)
                <a href="{{ route('products.index', array_merge($filters, ['category' => $c->slug])) }}" class="chip {{ ($filters['category'] ?? null) === $c->slug ? 'active' : '' }}" @if(($filters['category'] ?? null) === $c->slug) aria-current="true" @endif>{{ $c->name }}</a>
            @endforeach
        </div>

        <div class="row g-4">
            <aside class="col-lg-3" aria-label="Filters">
                <form method="GET" class="surface p-3 position-sticky" style="top:96px">
                    <input type="hidden" name="q" value="{{ $filters['q'] ?? '' }}">
                    <input type="hidden" name="category" value="{{ $filters['category'] ?? '' }}">
                    <x-field name="occasion" type="select" label="Occasion">
                        <option value="">Any occasion</option>
                        @foreach($occasions as $o)<option value="{{ $o->slug }}" @selected(($filters['occasion'] ?? '') === $o->slug)>{{ $o->name }}</option>@endforeach
                    </x-field>
                    <x-field name="store" type="select" label="Store">
                        <option value="">Any store</option>
                        @foreach($stores as $s)<option value="{{ $s->slug }}" @selected(($filters['store'] ?? '') === $s->slug)>{{ $s->name }}</option>@endforeach
                    </x-field>
                    <fieldset class="mb-3">
                        <legend class="form-label fs-6">Price (JOD)</legend>
                        <div class="d-flex gap-2">
                            <label class="visually-hidden" for="min">Minimum price</label>
                            <input id="min" type="number" name="min" min="0" step="1" value="{{ $filters['min'] ?? '' }}" class="form-control" placeholder="Min">
                            <label class="visually-hidden" for="max">Maximum price</label>
                            <input id="max" type="number" name="max" min="0" step="1" value="{{ $filters['max'] ?? '' }}" class="form-control" placeholder="Max">
                        </div>
                    </fieldset>
                    <x-field name="sort" type="select" label="Sort by">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: low to high</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: high to low</option>
                    </x-field>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary">Apply filters</button>
                        <a href="{{ route('products.index') }}" class="btn btn-light">Clear all</a>
                    </div>
                </form>
            </aside>
            <div class="col-lg-9">
                @if($products->isEmpty())
                    <x-empty icon="search-heart" title="No gifts match those filters" text="Try another occasion or widen the price range.">
                        <a href="{{ route('products.index') }}" class="btn btn-primary">Show all gifts</a>
                    </x-empty>
                @else
                    <div class="row g-3">
                        @foreach($products as $product)
                            <div class="col-6 col-md-4"><x-gift-card :product="$product" :tag="$product->category->name" /></div>
                        @endforeach
                    </div>
                    <div class="mt-4">{{ $products->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
