<div class="modal fade wishly-search" id="wishlySearch" tabindex="-1" aria-labelledby="wishlySearchTitle" aria-hidden="true"
     data-search-url="{{ route('search.index') }}"
     data-search-prompt="{{ __('Type at least two characters to search.') }}"
     data-search-loading="{{ __('Searching...') }}"
     data-search-empty="{{ __('No matching results.') }}"
     data-search-products="{{ __('Products') }}" data-search-stores="{{ __('Stores') }}"
     data-search-people="{{ __('People') }}" data-search-occasions="{{ __('Occasions') }}"
     data-search-error="{{ __('Search is unavailable. Please try again.') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h2 class="h5 mb-0" id="wishlySearchTitle">{{ __('Find something special') }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="search-input-wrap">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" class="form-control" data-search-input maxlength="80"
                           placeholder="{{ __('Search gifts, stores, people or occasions') }}" aria-label="{{ __('Search gifts, stores, people or occasions') }}" autocomplete="off" dir="auto">
                    <button type="button" class="search-camera" disabled title="{{ __('Image search coming soon') }}" aria-label="{{ __('Image search coming soon') }}"><i class="bi bi-camera" aria-hidden="true"></i></button>
                </div>
                <div class="search-filters" role="group" aria-label="{{ __('Search category') }}">
                    @foreach(['all' => ['grid', 'All'], 'products' => ['gift', 'Products'], 'stores' => ['shop', 'Stores'], 'people' => ['people', 'People'], 'occasions' => ['calendar-heart', 'Occasions']] as $type => [$icon, $label])
                        <button type="button" data-search-type="{{ $type }}" aria-pressed="{{ $type === 'all' ? 'true' : 'false' }}">
                            <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                            <span>{{ __($label) }}</span>
                        </button>
                    @endforeach
                </div>
                <p class="text-secondary small my-3" data-search-status role="status">{{ __('Type at least two characters to search.') }}</p>
                <div class="search-results" data-search-results></div>
            </div>
        </div>
    </div>
</div>
