<x-layouts.app :title="__('Occasions')">
    <div class="container container-wide py-5">
        <h1 class="section-title">{{ __('Occasions worth celebrating') }}</h1>
        <p class="lead-muted mb-4">{{ __('Current and upcoming seasons') }}</p>
        <div class="row g-3 mb-4">
            @foreach($public as $occasion)
                <div class="col-6 col-sm-4 col-lg-2">
                    <a href="{{ route('products.index', ['occasion' => $occasion->slug]) }}" class="season-card" data-season="{{ $occasion->slug }}">
                        <i class="bi bi-{{ config('occasions.icons.'.$occasion->slug, 'gift') }}" aria-hidden="true"></i>
                        <span>{{ __($occasion->name) }}</span>
                    </a>
                </div>
            @endforeach
        </div>
        @if($personal->isNotEmpty())
            <x-occasion-bubble :occasions="$personal" />
        @endif
    </div>
</x-layouts.app>
