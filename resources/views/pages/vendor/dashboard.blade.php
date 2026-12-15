<x-layouts.dashboard title="Overview">
    <x-slot:actions>@if($stats)<x-range-filter :range="$range" />@endif</x-slot:actions>
    @include('pages.vendor._store-state')
    @if($stats)
        <div class="row g-3 mb-3">
            @foreach($stats['kpis'] as $i => $kpi)
                <div class="col-6 col-xl-3"><x-kpi :kpi="$kpi" :icon="['cash-coin', 'gift', 'box-seam', 'shop'][$i]" /></div>
            @endforeach
        </div>
        <div class="row g-3 mb-3">
            <div class="col-xl-8">
                <div class="chart-card">
                    <h2 class="h6 mb-3">Gift sales, {{ strtolower($range['label']) }} (JOD)</h2>
                    <x-chart type="line" label="Gift sales over time" unit="JOD" :labels="$stats['series']['labels']" :datasets="[['label' => 'Sales', 'data' => $stats['series']['values']]]" />
                </div>
            </div>
            <div class="col-xl-4">
                <div class="chart-card">
                    <h2 class="h6 mb-3">Orders by stage</h2>
                    <x-chart type="doughnut" size="sm" label="Orders by stage" :labels="$stats['statuses']->keys()->map(fn ($s) => ucfirst(str_replace('_', ' ', $s)))->all()" :datasets="[['label' => 'Orders', 'data' => $stats['statuses']->values()->all()]]" />
                </div>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="chart-card">
                    <h2 class="h6 mb-3">Best sellers</h2>
                    @php($max = max(1, $stats['topProducts']->max('count') ?? 1))
                    @forelse($stats['topProducts'] as $p)
                        <div class="bar-row mb-3"><span class="text-truncate">{{ $p['name'] }}</span><strong>{{ $p['count'] }}</strong><div class="bar"><span style="width:{{ $p['count'] / $max * 100 }}%"></span></div></div>
                    @empty
                        <p class="text-secondary mb-0">No sales in this period yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="col-lg-6">
                <div class="chart-card">
                    <h2 class="h6 mb-3">Gifts sold per day</h2>
                    <x-chart type="bar" size="sm" label="Gifts sold over time" :labels="$stats['countSeries']['labels']" :datasets="[['label' => 'Gifts', 'data' => $stats['countSeries']['values']]]" />
                    <p class="small text-secondary mb-0 mt-2">{{ $stats['groupShare'] }}% of these were Gift Together orders.</p>
                </div>
            </div>
        </div>
    @endif
</x-layouts.dashboard>
