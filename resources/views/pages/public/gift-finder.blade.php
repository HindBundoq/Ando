<x-layouts.app :title="__('Gift Finder')">
    <section class="container container-wide py-5">
        <x-gift-experience-hero :heading="__('Find a gift they will love.')" :description="__('Choose an occasion, interests and budget to find matching gifts.')" icon="stars" />
        <x-gift-experience-nav />
        <form method="GET" action="{{ route('gift-finder.index') }}" class="card p-4 mb-4">
            <input type="hidden" name="find" value="1">
            @if($errors->any())
                <div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            @endif
            <fieldset class="mb-4 border rounded-3 p-3">
                <legend class="h5">1. {{ __('Occasion') }}</legend>
                <label for="finder-occasion" class="form-label">{{ __('Choose an occasion') }}</label>
                <select id="finder-occasion" name="occasion" class="form-select">
                    <option value="">{{ __('Any occasion') }}</option>
                    @foreach($occasions as $occasion)
                        <option value="{{ $occasion->slug }}" @selected(($filters['occasion'] ?? '') === $occasion->slug)>{{ __($occasion->name) }}</option>
                    @endforeach
                </select>
            </fieldset>
            <fieldset class="mb-4 border rounded-3 p-3">
                <legend class="h5">2. {{ __('Interests') }}</legend>
                <label for="finder-category" class="form-label">{{ __('Categories') }}</label>
                <select id="finder-category" name="category" class="form-select mb-3">
                    <option value="">{{ __('All gifts') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ __($category->name) }}</option>
                    @endforeach
                </select>
                <label for="finder-q" class="form-label">{{ __('Optional gift keyword') }}</label>
                <input id="finder-q" name="q" class="form-control" maxlength="80" dir="auto" value="{{ $filters['q'] ?? '' }}">
            </fieldset>
            <fieldset class="mb-4 border rounded-3 p-3">
                <legend class="h5">3. {{ __('Budget') }}</legend>
                <label for="finder-max" class="form-label">{{ __('Maximum price (JOD)') }}</label>
                <input id="finder-max" name="max" type="number" min="0" max="100000" step="0.001" class="form-control" value="{{ $filters['max'] ?? '' }}">
            </fieldset>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-primary" type="submit"><i class="bi bi-gift" aria-hidden="true"></i> {{ __('Find matching gifts') }}</button>
                <a class="btn btn-outline-secondary" href="{{ route('gift-finder.index') }}">{{ __('Start over') }}</a>
            </div>
        </form>
        @if($products !== null)
            <h2 class="h4 mb-3">{{ __('Matching gifts') }} ({{ $products->total() }})</h2>
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-sm-6 col-lg-4"><x-discover-card :product="$product" :wished="in_array($product->id, $wishedIds)" /></div>
                @empty
                    <div class="col-12"><div class="card p-4 text-center"><i class="bi bi-search fs-2 mb-2" aria-hidden="true"></i><p>{{ __('No matching gifts. Try changing your choices or increasing your budget.') }}</p><a class="btn btn-outline-secondary align-self-center" href="{{ route('gift-finder.index') }}">{{ __('Start over') }}</a></div></div>
                @endforelse
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </section>
</x-layouts.app>
