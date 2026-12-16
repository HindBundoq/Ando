<x-layouts.owner :store="$store">
    <section class="owner-welcome owner-enter">
        <div><h1>{{ __('owner.welcome') }}</h1><p>{{ $store->name }} · {{ __('owner.lead') }}</p></div>
        @if($stats)
        <div class="owner-actions">
            <form method="GET" action="{{ route('vendor.dashboard') }}">
                <select class="form-select" name="range" aria-label="{{ __('owner.period') }}" onchange="this.form.submit()">
                    @foreach(\App\Services\StatsService::RANGES as $key => $label)
                        <option value="{{ $key }}" @selected($range['key'] === $key)>{{ __('owner.'.$key) }}</option>
                    @endforeach
                </select>
            </form>
            <a class="btn btn-outline-primary" href="{{ route('vendor.orders.index') }}">{{ __('owner.orders') }}</a>
            <a class="btn btn-primary" href="{{ route('vendor.products.create') }}"><i class="bi bi-plus-lg"></i> {{ __('owner.add') }}</a>
        </div>
        @endif
    </section>
    @if(!$stats)
        <div class="owner-card"><h2>{{ __('owner.'.$store->status) }}</h2><p>{{ $store->rejection_reason }}</p><a href="{{ route('vendor.store.edit') }}">{{ __('owner.store') }}</a></div>
    @else
        <section class="owner-kpis owner-enter">
            @foreach($stats['kpis'] as $index => $kpi)
                <article class="owner-card owner-kpi">
                    <i class="bi bi-{{ ['cash-coin','gift','clipboard-check','box-seam'][$index] }} owner-icon"></i>
                    <h2>{{ __('owner.'.['sales','sold','prepare','active'][$index]) }}</h2>
                    <strong class="owner-value"><bdi data-count="{{ $kpi['value'] }}" data-decimals="{{ $index === 0 ? 3 : 0 }}">{{ number_format((float)$kpi['value'], $index === 0 ? 3 : 0) }}</bdi> @if($index === 0)<small>{{ __('owner.currency') }}</small>@endif</strong>
                    <p class="owner-muted">{{ $index < 2 ? __('owner.'.$range['key']) : __('owner.current') }}</p>
                    @if($index < 2 && $kpi['change'] !== null)<small class="{{ $kpi['change'] >= 0 ? 'text-success' : 'text-danger' }}">{{ $kpi['change'] }}% · {{ __('owner.compare') }}</small>@endif
                </article>
            @endforeach
        </section>
        <section class="owner-charts owner-enter">
            <article class="owner-card"><h2>{{ __('owner.chart') }}</h2>
                @if(array_sum($stats['series']['values']) > 0)
                    <x-chart type="line" :label="__('owner.chart')" :unit="__('owner.currency')" :labels="$stats['series']['labels']" :datasets="[['label' => __('owner.sales'), 'data' => $stats['series']['values']]]" />
                @else <p class="owner-empty">{{ __('owner.empty') }}</p> @endif
            </article>
            <article class="owner-card"><h2>{{ __('owner.status') }}</h2><p class="owner-muted">{{ __('owner.all') }}</p>
                @if($stats['statuses']->sum() > 0)
                    <x-chart type="doughnut" size="sm" :label="__('owner.status')" :labels="$stats['statuses']->keys()->map(fn ($status) => __('owner.'.$status))->all()" :datasets="[['label' => __('owner.orders'), 'data' => $stats['statuses']->values()->all()]]" />
                @else <p class="owner-empty">{{ __('owner.empty') }}</p> @endif
            </article>
        </section>
        <section class="owner-details owner-enter">
            <article class="owner-card"><h2>{{ __('owner.recent') }}</h2>
                @if($recentOrders->isEmpty())<p class="owner-empty">{{ __('owner.empty') }}</p>
                @else
                <div class="table-responsive"><table class="table table-sm"><thead><tr>@foreach(['number','product','date','amount','status'] as $column)<th scope="col">{{ __('owner.'.$column) }}</th>@endforeach</tr></thead><tbody>
                    @foreach($recentOrders as $order)<tr><td>{{ $order->number() }}</td><td>{{ __($order->product->name) }}</td><td>{{ $order->paid_at->format('Y-m-d') }}</td><td><x-money :amount="$order->product_price" /></td><td><x-status-badge :status="$order->status" /></td></tr>@endforeach
                </tbody></table></div>
                @endif
                <a href="{{ route('vendor.orders.index') }}">{{ __('owner.orders') }}</a>
            </article>
            <article class="owner-card"><h2>{{ __('owner.best') }}</h2>
                @php($maximum = max(1, $stats['topProducts']->max('count') ?? 1))
                @forelse($stats['topProducts'] as $product)
                    <div class="owner-best"><span>{{ __($product['name']) }}</span><strong>{{ $product['count'] }}</strong></div><div class="owner-bar"><span style="width:{{ $product['count'] / $maximum * 100 }}%"></span></div>
                @empty <p class="owner-empty">{{ __('owner.empty') }}</p> @endforelse
            </article>
            <div class="owner-aside">
                <article class="owner-card"><h2>{{ __('owner.alerts') }}</h2>
                    @if($lowStock)<a class="owner-alert" href="{{ route('vendor.products.index') }}">{{ __('owner.low', ['count' => $lowStock]) }}</a>@endif
                    @if($stats['kpis'][2]['value'])<a class="owner-alert" href="{{ route('vendor.orders.index', ['status' => 'paid']) }}">{{ __('owner.waiting', ['count' => $stats['kpis'][2]['value']]) }}</a>@endif
                    @if(!$lowStock && !$stats['kpis'][2]['value'])<p>{{ __('owner.clear') }}</p>@endif
                </article>
                <article class="owner-card"><h2>{{ __('owner.subscription') }}</h2><strong>{{ __('owner.'.($store->hasActiveSubscription() ? 'sub_active' : 'sub_inactive')) }}</strong><p>{{ __('owner.until') }}: {{ $store->subscription_ends_at?->format('Y-m-d') ?? '—' }}</p><a href="{{ route('vendor.subscription') }}" class="btn btn-outline-primary">{{ __('owner.manage') }}</a></article>
            </div>
        </section>
    @endif
</x-layouts.owner>
