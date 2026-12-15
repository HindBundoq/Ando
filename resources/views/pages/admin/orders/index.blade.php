<x-layouts.dashboard title="Orders & delivery" area="admin">
    @include('pages.admin._filters', ['route' => 'admin.orders.index', 'current' => $status, 'options' => ['' => 'All', 'paid' => 'Paid', 'preparing' => 'Preparing', 'ready' => 'Ready for pickup', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled']])
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-wishly table-hover">
                <thead><tr><th scope="col">Order</th><th scope="col">Gift</th><th scope="col">Store</th><th scope="col">Recipient</th><th scope="col">Total</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    @forelse($orders as $o)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $o) }}" class="fw-semibold text-nowrap">{{ $o->number() }}</a> @if($o->group_gift_id)<i class="bi bi-people-fill text-cherry" title="Gift Together" aria-label="Gift Together"></i>@endif</td>
                            <td>{{ $o->product->name }}</td>
                            <td class="small">{{ $o->product->store->name }}</td>
                            <td class="small">{{ $o->recipient->full_name }} · {{ $o->delivery_governorate }}</td>
                            <td><x-money :amount="\App\Support\Money::fromFils($o->totalFils())" /></td>
                            <td><x-status-badge :status="$o->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-secondary">No orders here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</x-layouts.dashboard>
