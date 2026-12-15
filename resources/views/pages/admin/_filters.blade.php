{{-- Status chips for admin lists. --}}
<div class="d-flex flex-wrap gap-2 mb-3" aria-label="Filter by status">
    @foreach($options as $key => $label)
        <a href="{{ route($route, array_filter(array_merge(request()->except('page', 'status'), ['status' => $key]))) }}" class="chip {{ ($current ?? '') === $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</div>
