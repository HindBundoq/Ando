@props(['range'])
<form method="GET" class="d-flex align-items-center gap-2" role="search" aria-label="Date range">
    <label for="range" class="small fw-semibold text-secondary text-nowrap">Showing</label>
    <select id="range" name="range" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
        @foreach(\App\Services\StatsService::RANGES as $key => $label)
            <option value="{{ $key }}" @selected($range['key'] === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <noscript><button class="btn btn-sm btn-outline-secondary">Apply</button></noscript>
</form>
