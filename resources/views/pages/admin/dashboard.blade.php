<x-layouts.dashboard title="Overview" area="admin">
    <x-slot:actions><x-range-filter :range="$range" /></x-slot:actions>
    @if($pendingStores->isNotEmpty() || $flaggedReviews)
        <div class="aurora rounded-4 p-3 mb-3 d-flex flex-wrap gap-3 align-items-center">
            <i class="bi bi-inbox fs-4 text-cherry" aria-hidden="true"></i>
            <span class="me-auto fw-semibold">Needs your attention</span>
            @if($pendingStores->isNotEmpty())<a href="{{ route('admin.stores.index', ['status' => 'pending']) }}" class="btn btn-sm btn-glass">{{ $pendingStores->count() }} store {{ Str::plural('application', $pendingStores->count()) }}</a>@endif
            @if($flaggedReviews)<a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-glass">{{ $flaggedReviews }} flagged {{ Str::plural('review', $flaggedReviews) }}</a>@endif
        </div>
    @endif
    <div class="row g-3 mb-3">
        @foreach($stats['kpis'] as $i => $kpi)
            <div class="col-6 col-md-4 col-xl-3"><x-kpi :kpi="$kpi" :icon="['people', 'shop', 'hourglass-split', 'check2-circle', 'people-fill', 'cash-stack', 'credit-card'][$i]" /></div>
        @endforeach
    </div>
    <div class="row g-3 mb-3">
        <div class="col-xl-8">
            <div class="chart-card">
                <h2 class="h6 mb-3">Individual vs group gifts, {{ strtolower($range['label']) }}</h2>
                <x-chart type="bar" label="Individual and group gifts over time" :labels="$stats['series']['individual']['labels']"
                    :datasets="[['label' => 'Individual', 'data' => $stats['series']['individual']['values']], ['label' => 'Gift Together', 'data' => $stats['series']['group']['values']]]" />
            </div>
        </div>
        <div class="col-xl-4">
            <div class="chart-card">
                <h2 class="h6 mb-3">Gifts by category</h2>
                @if($stats['categories']->isEmpty())
                    <p class="text-secondary">No gifts in this period.</p>
                @else
                    <x-chart type="doughnut" size="sm" label="Gifts by category" :labels="$stats['categories']->pluck('name')->all()" :datasets="[['label' => 'Gifts', 'data' => $stats['categories']->pluck('count')->all()]]" />
                @endif
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="chart-card">
                <h2 class="h6 mb-3">Seasonal pattern (gifts per month, last 2 years)</h2>
                <x-chart type="line" size="sm" label="Gifts by calendar month" :labels="$stats['seasonal']['labels']" :datasets="[['label' => 'Gifts', 'data' => $stats['seasonal']['values']]]" />
            </div>
        </div>
        <div class="col-lg-5">
            <div class="chart-card">
                <h2 class="h6 mb-3">Most gifted</h2>
                @php($max = max(1, $stats['topProducts']->max('count') ?? 1))
                @forelse($stats['topProducts'] as $p)
                    <div class="bar-row mb-3"><span class="text-truncate">{{ $p['name'] }}</span><strong>{{ $p['count'] }}</strong><div class="bar"><span style="width:{{ $p['count'] / $max * 100 }}%"></span></div></div>
                @empty
                    <p class="text-secondary mb-0">No gifts in this period.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.dashboard>
