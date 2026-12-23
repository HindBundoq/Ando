<x-layouts.app :title="__('Compare gifts')">
    <section class="container container-wide py-5">
        <x-gift-experience-hero :heading="__('Compare gifts')" :description="__('Compare up to four available gifts side by side.')" icon="columns-gap" />
        <x-gift-experience-nav />
        <p class="fw-semibold" role="status">{{ __('Selected gifts') }}: {{ $products->count() }} / 4</p>
        @if($errors->any())
            <div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        @if($missing > 0)
            <p class="alert alert-warning">{{ __('Some selected gifts are no longer available.') }}</p>
        @endif
        @if($products->isNotEmpty())
            <div class="table-responsive mb-4 border rounded-3" tabindex="0" role="region" aria-label="{{ __('Gift comparison') }}">
                <table class="table table-bordered align-middle text-center mb-0">
                    <caption>{{ __('Gift comparison') }}</caption>
                    <thead><tr><th scope="col">{{ __('Gift') }}</th>
                        @foreach($products as $product)
                            <th scope="col" style="min-width:160px">
                                <div class="mx-auto mb-2" style="width:100px;height:100px;overflow:hidden"><x-product-image :product="$product" /></div>
                                <a href="{{ route('products.show', $product) }}">{{ __($product->name) }}</a>
                                <div><a class="btn btn-sm btn-outline-secondary mt-2" href="{{ route('gift-comparison.index', ['products' => array_values(array_diff($products->modelKeys(), [$product->id])), 'q' => $filters['q'] ?? null]) }}">{{ __('Remove') }}</a></div>
                            </th>
                        @endforeach
                    </tr></thead>
                    <tbody>
                        <tr><th scope="row">{{ __('Price') }}</th>@foreach($products as $product)<td><x-money :amount="$product->price" /> @if($products->count() > 1 && $product->price == $products->first()->price)<span class="d-block text-success small">{{ __('Lowest price') }}</span>@endif</td>@endforeach</tr>
                        <tr><th scope="row">{{ __('Store') }}</th>@foreach($products as $product)<td>{{ $product->store->name }}</td>@endforeach</tr>
                        <tr><th scope="row">{{ __('Category') }}</th>@foreach($products as $product)<td>{{ __($product->category->name) }}</td>@endforeach</tr>
                        <tr><th scope="row">{{ __('Rating') }}</th>@foreach($products as $product)<td>{{ $product->rating === null ? __('Not rated yet') : number_format($product->rating, 1).' / 5' }} ({{ $product->approved_reviews_count }})</td>@endforeach</tr>
                        <tr><th scope="row">{{ __('Availability') }}</th>@foreach($products as $product)<td>{{ __('In stock') }}</td>@endforeach</tr>
                        <tr><th scope="row">{{ __('Description') }}</th>@foreach($products as $product)<td class="text-break">{{ Str::limit($product->description, 200) }}</td>@endforeach</tr>
                    </tbody>
                </table>
            </div>
            <a class="btn btn-outline-secondary mb-4" href="{{ route('gift-comparison.index') }}">{{ __('Clear comparison') }}</a>
        @endif
        @if($products->count() < 4)
            <form method="GET" action="{{ route('gift-comparison.index') }}" class="card p-3 mb-3">
                @foreach($products as $product)<input type="hidden" name="products[]" value="{{ $product->id }}">@endforeach
                <label for="compare-search" class="form-label">{{ __('Search gifts') }}</label>
                <div class="input-group"><input id="compare-search" class="form-control" name="q" maxlength="80" value="{{ $filters['q'] ?? '' }}"><button class="btn btn-primary">{{ __('Search') }}</button></div>
            </form>
            <div class="row g-3">
                @forelse($candidates as $candidate)
                    <div class="col-sm-6 col-lg-4"><div class="card p-3 h-100">
                        <div class="mx-auto mb-3" style="width:120px;height:120px;overflow:hidden"><x-product-image :product="$candidate" /></div>
                        <a href="{{ route('products.show', $candidate) }}">{{ __($candidate->name) }}</a>
                        <p>{{ $candidate->store->name }} · <x-money :amount="$candidate->price" /></p>
                        <a class="btn btn-outline-primary mt-auto" href="{{ route('gift-comparison.index', ['products' => array_merge($products->modelKeys(), [$candidate->id]), 'q' => $filters['q'] ?? null]) }}">{{ __('Add to comparison') }}</a>
                    </div></div>
                @empty<p>{{ __('No matching gifts.') }}</p>@endforelse
            </div>
            <div class="mt-3">{{ $candidates->links() }}</div>
        @endif
    </section>
</x-layouts.app>
