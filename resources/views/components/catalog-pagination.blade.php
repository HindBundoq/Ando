@props(['items'])
@if($items->hasPages())
    <nav class="discover-pagination" aria-label="{{ __('Pagination') }}">
        @if($items->previousPageUrl())
            <a class="btn discover-clear" href="{{ $items->previousPageUrl() }}">{{ __('Previous') }}</a>
        @endif
        <span>{{ __('Page :current of :last', ['current' => $items->currentPage(), 'last' => $items->lastPage()]) }}</span>
        @if($items->nextPageUrl())
            <a class="btn discover-clear" href="{{ $items->nextPageUrl() }}">{{ __('Next') }}</a>
        @endif
    </nav>
@endif
