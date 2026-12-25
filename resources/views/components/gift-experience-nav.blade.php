<nav class="d-flex flex-wrap gap-2 mb-4" aria-label="{{ __('Gift tools') }}">
    @php($tools = ['gift-finder.index' => ['Gift Finder', 'gift'], 'gift-comparison.index' => ['Compare gifts', 'columns-gap']])
    @if(auth()->user()?->isPersonal())
        @php($tools['gift-planner.index'] = ['Gift Planner', 'calendar-heart'])
    @endif
    @foreach($tools as $route => [$label, $icon])
        <a href="{{ route($route) }}" class="btn {{ request()->routeIs($route) ? 'btn-primary' : 'btn-outline-secondary' }}" @if(request()->routeIs($route)) aria-current="page" @endif>
            <i class="bi bi-{{ $icon }}" aria-hidden="true"></i> {{ __($label) }}
        </a>
    @endforeach
</nav>
