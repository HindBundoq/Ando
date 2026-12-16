<x-layouts.dashboard title="Subscription">
    @include('pages.vendor._store-state')
    <div class="row g-3" style="max-width:1000px">
        <div class="col-md-6">
            <div class="kpi">
                <span class="kpi__label">Current plan</span>
                @if(! $store->approved_at)
                    <p class="fs-4 fw-bold mb-1">Awaiting approval</p>
                    <p class="text-secondary mb-0">Your {{ config('wishly.subscription.trial_days') }}-day free trial starts when your store is approved.</p>
                @else
                    <p class="fs-4 fw-bold mb-1">{{ $store->isOnTrial() ? 'Free trial' : 'Monthly plan' }}</p>
                    @if($store->hasActiveSubscription())
                        <p class="mb-0">Active until <strong>{{ $store->subscription_ends_at->format('j M Y') }}</strong> ({{ $store->subscription_ends_at->diffForHumans() }})</p>
                    @else
                        <p class="text-danger mb-0">Ended {{ $store->subscription_ends_at?->format('j M Y') }}</p>
                    @endif
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="kpi aurora">
                <span class="kpi__label">toGift monthly</span>
                <p class="fs-3 fw-bold mb-1"><x-money :amount="$price" /> <small class="fs-6 text-secondary">/ month</small></p>
                <p class="small text-secondary">Renewing adds one month to your current end date, so you never lose days.</p>
                <form method="POST" action="{{ route('vendor.subscription.renew') }}">@csrf
                    <button class="btn btn-primary" @disabled(! $store->isApproved())><i class="bi bi-credit-card" aria-hidden="true"></i>Pay for one month</button>
                </form>
            </div>
        </div>
    </div>
    <h2 class="h5 mt-4">Payment history</h2>
    <div class="table-card" style="max-width:1000px">
        <div class="table-responsive">
            <table class="table table-wishly">
                <thead><tr><th scope="col">Date</th><th scope="col">Amount</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    @forelse($history as $p)
                        <tr><td>{{ ($p->paid_at ?? $p->created_at)->format('j M Y') }}</td><td><x-money :amount="$p->amount" /></td><td><x-status-badge :status="$p->status" /></td></tr>
                    @empty
                        <tr><td colspan="3" class="text-secondary">No payments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.dashboard>
