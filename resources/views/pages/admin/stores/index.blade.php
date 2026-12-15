<x-layouts.dashboard title="Stores" area="admin">
    @include('pages.admin._filters', ['route' => 'admin.stores.index', 'current' => $status, 'options' => ['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'suspended' => 'Suspended']])
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-wishly table-hover">
                <thead><tr><th scope="col">Store</th><th scope="col">Owner</th><th scope="col">Governorate</th><th scope="col">Gifts</th><th scope="col">Subscription</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    @forelse($stores as $s)
                        <tr>
                            <td><a href="{{ route('admin.stores.show', $s) }}" class="fw-semibold">{{ $s->name }}</a></td>
                            <td class="small">{{ $s->owner->full_name }}</td>
                            <td>{{ $s->governorate }}</td>
                            <td>{{ $s->products_count }}</td>
                            <td class="small text-nowrap">{{ $s->subscription_ends_at ? ($s->hasActiveSubscription() ? 'until ' : 'ended ').$s->subscription_ends_at->format('j M Y') : '—' }}</td>
                            <td><x-status-badge :status="$s->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-secondary">No stores here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $stores->links() }}</div>
</x-layouts.dashboard>
