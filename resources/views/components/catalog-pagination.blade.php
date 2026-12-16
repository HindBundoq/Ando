@props(['items', 'arrows' => false])
@if($items->hasPages())
    <nav class="discover-pagination" aria-label="{{ __('Pagination') }}">
        @if($items->previousPageUrl())
            <a class="btn {{ $arrows ? 'discover-pagination__arrow discover-pagination__arrow--previous' : 'discover-clear' }}"
               href="{{ $items->previousPageUrl() }}" rel="prev" aria-label="{{ __('Previous') }}">
                @if($arrows)
                    <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}" aria-hidden="true"></i>
                @else
                    {{ __('Previous') }}
                @endif
            </a>
        @elseif($arrows)
            <span class="discover-pagination__arrow discover-pagination__arrow--previous is-disabled" aria-hidden="true">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
            </span>
        @endif
        <span class="discover-pagination__count">{{ __('Page :current of :last', ['current' => $items->currentPage(), 'last' => $items->lastPage()]) }}</span>
        @if($items->nextPageUrl())
            <a class="btn {{ $arrows ? 'discover-pagination__arrow discover-pagination__arrow--next' : 'discover-clear' }}"
               href="{{ $items->nextPageUrl() }}" rel="next" aria-label="{{ __('Next') }}">
                @if($arrows)
                    <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" aria-hidden="true"></i>
                @else
                    {{ __('Next') }}
                @endif
            </a>
        @elseif($arrows)
            <span class="discover-pagination__arrow discover-pagination__arrow--next is-disabled" aria-hidden="true">
                <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </span>
        @endif
    </nav>
@endif
