<x-layouts.owner :store="$store" :title="__('owner_products.heading')">
    <section class="owner-welcome owner-enter">
        <div><h1><i class="bi bi-box-seam" aria-hidden="true"></i> {{ __('owner_products.heading') }}</h1><p>{{ __('owner_products.intro') }}</p></div>
        <a href="{{ route('vendor.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> {{ __('owner_products.add') }}</a>
    </section>
    @unless($store->hasActiveSubscription())
        <div class="alert alert-warning">{{ __('owner_products.sub_notice') }} <a href="{{ route('vendor.subscription') }}">{{ __('owner_products.renew') }}</a></div>
    @endunless
    <section class="owner-kpis owner-enter">
        @foreach(['total' => ['total', 'boxes'], 'active' => ['active_total', 'check-circle'], 'low' => ['low', 'exclamation-triangle'], 'out' => ['out', 'x-circle']] as $key => [$label, $icon])
            <article class="owner-card owner-product-kpi owner-product-kpi-{{ $key }}">
                <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                <div><h2>{{ __('owner_products.'.$label) }}</h2><strong class="owner-value" data-count="{{ $counts[$key] }}">{{ $counts[$key] }}</strong></div>
            </article>
        @endforeach
    </section>
    <form method="GET" action="{{ route('vendor.products.index') }}" class="owner-card owner-product-filters owner-enter" id="product-filters">
        <div class="owner-product-search">
            <label class="visually-hidden" for="product-search">{{ __('owner_products.search') }}</label>
            <input id="product-search" name="q" type="search" class="form-control" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('owner_products.search') }}" maxlength="120">
        </div>
        <select name="category" class="form-select" aria-label="{{ __('owner_products.category') }}">
            <option value="">{{ __('owner_products.all_categories') }}</option>
            @foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)($filters['category'] ?? '') === (string)$category->id)>{{ __($category->name) }}</option>@endforeach
        </select>
        <select name="status" class="form-select" aria-label="{{ __('owner_products.status') }}">
            <option value="">{{ __('owner_products.all_statuses') }}</option>
            @foreach(['active','inactive','blocked'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ __('owner_products.'.$status) }}</option>@endforeach
        </select>
        <select name="stock" class="form-select" aria-label="{{ __('owner_products.stock') }}">
            <option value="">{{ __('owner_products.all_stock') }}</option>
            @foreach(['available','low','out'] as $stock)<option value="{{ $stock }}" @selected(($filters['stock'] ?? '') === $stock)>{{ __('owner_products.'.$stock) }}</option>@endforeach
        </select>
        <select name="sort" class="form-select" aria-label="{{ __('owner_products.sort') }}">
            @foreach(['newest','price_asc','price_desc','best_selling'] as $sort)<option value="{{ $sort }}" @selected(($filters['sort'] ?? 'newest') === $sort)>{{ __('owner_products.'.$sort) }}</option>@endforeach
        </select>
        <select name="per_page" class="form-select" aria-label="{{ __('owner_products.per_page') }}">
            @foreach([8,12,24] as $size)<option value="{{ $size }}" @selected((int)($filters['per_page'] ?? 8) === $size)>{{ $size }}</option>@endforeach
        </select>
        <input type="hidden" name="view" id="product-view" value="{{ $filters['view'] ?? 'grid' }}">
        <button type="submit" class="btn btn-primary">{{ __('owner_products.apply') }}</button>
        <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-secondary">{{ __('owner_products.reset') }}</a>
        <div class="owner-view-switch" role="group" aria-label="{{ __('owner_products.heading') }}">
            <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" data-product-view="grid" class="btn btn-sm btn-outline-primary" aria-pressed="{{ ($filters['view'] ?? 'grid') === 'grid' ? 'true' : 'false' }}"><i class="bi bi-grid" aria-hidden="true"></i> {{ __('owner_products.grid') }}</a>
            <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}" data-product-view="table" class="btn btn-sm btn-outline-primary" aria-pressed="{{ ($filters['view'] ?? 'grid') === 'table' ? 'true' : 'false' }}"><i class="bi bi-list-ul" aria-hidden="true"></i> {{ __('owner_products.table') }}</a>
        </div>
    </form>
    @if($products->isEmpty())
        <section class="owner-card owner-product-empty owner-enter">
            <i class="bi bi-box-seam" aria-hidden="true"></i>
            <h2>{{ __('owner_products.'.($counts['total'] ? 'no_results' : 'empty_title')) }}</h2>
            @if($counts['total'])
                <a class="btn btn-outline-primary" href="{{ route('vendor.products.index') }}">{{ __('owner_products.reset') }}</a>
            @else
                <p>{{ __('owner_products.empty_text') }}</p><a class="btn btn-primary" href="{{ route('vendor.products.create') }}">{{ __('owner_products.add') }}</a>
            @endif
        </section>
    @else
        <section class="owner-product-grid owner-enter" data-product-panel="grid" @if(($filters['view'] ?? 'grid') !== 'grid') hidden @endif>
            @foreach($products as $product)
                <article class="owner-card owner-product-card">
                    <div class="owner-product-photo">
                        <x-product-image :product="$product" alt="" class="w-100 h-100 object-fit-cover" />
                        <span class="owner-product-status owner-product-status-{{ $product->status }}">{{ __('owner_products.'.$product->status) }}</span>
                    </div>
                    <div class="owner-product-info">
                        <h2>{{ $product->name }}</h2><p class="owner-muted">{{ __($product->category?->name ?? '—') }}</p>
                        <strong class="owner-product-price"><x-money :amount="$product->price" /></strong>
                        <div class="owner-product-stock">@include('pages.vendor.products._stock')</div>
                        <small class="owner-muted">{{ __('owner_products.sold') }}: {{ $product->sold_count }}</small>
                        @include('pages.vendor.products._actions')
                    </div>
                </article>
            @endforeach
        </section>
        <section class="owner-card owner-enter" data-product-panel="table" @if(($filters['view'] ?? 'grid') !== 'table') hidden @endif>
            <div class="table-responsive"><table class="table table-hover align-middle owner-products-table">
                <thead><tr>@foreach(['product','category','price','stock','sold','status','actions'] as $column)<th scope="col">{{ __('owner_products.'.$column) }}</th>@endforeach</tr></thead>
                <tbody>@foreach($products as $product)
                    <tr>
                        <td><div class="owner-product-table-name"><span><x-product-image :product="$product" alt="" class="w-100 h-100 object-fit-cover" /></span><strong>{{ $product->name }}</strong></div></td>
                        <td>{{ __($product->category?->name ?? '—') }}</td><td><x-money :amount="$product->price" /></td>
                        <td>@include('pages.vendor.products._stock')</td><td>{{ $product->sold_count }}</td>
                        <td><span class="owner-product-status owner-product-status-{{ $product->status }}">{{ __('owner_products.'.$product->status) }}</span></td>
                        <td>@include('pages.vendor.products._actions')</td>
                    </tr>
                @endforeach</tbody>
            </table></div>
        </section>
        <div class="owner-product-pagination">
            <span>{{ __('owner_products.results', ['from' => $products->firstItem(), 'to' => $products->lastItem(), 'total' => $products->total()]) }}</span>
            {{ $products->links() }}
        </div>
    @endif
    <script src="{{ asset('js/owner-products.js') }}" defer></script>
</x-layouts.owner>
