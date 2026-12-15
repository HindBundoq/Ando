<x-layouts.dashboard :title="'Order '.$order->number()" area="admin">
    <x-slot:actions><x-status-badge :status="$order->status" /></x-slot:actions>
    @php($store = $order->product->store)
    @php($payments = $order->group_gift_id ? $order->groupGift->contributions()->with('user')->where('status', '!=', 'pending')->get() : $order->payments)
    <div class="row g-3" style="max-width:1100px">
        <div class="col-lg-7">
            <div class="surface p-3 p-md-4 mb-3">
                <h2 class="h5">Delivery</h2>
                <dl class="row small mb-0">
                    <dt class="col-sm-4 fw-normal text-secondary">Recipient</dt><dd class="col-sm-8">{{ $order->recipient->full_name }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Phone</dt><dd class="col-sm-8">{{ $order->delivery_phone }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Address</dt><dd class="col-sm-8">{{ $order->delivery_address }}, {{ $order->delivery_governorate }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Pick up from</dt><dd class="col-sm-8">{{ $store->name }} · {{ $store->address }}, {{ $store->governorate }} · {{ $store->phone }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Card message</dt><dd class="col-sm-8">{{ $order->gift_message ?: '—' }}</dd>
                </dl>
            </div>
            <div class="surface p-3 p-md-4">
                <h2 class="h5">Payments</h2>
                <ul class="list-unstyled mb-0 small">
                    @forelse($payments as $p)
                        <li class="d-flex flex-wrap justify-content-between gap-2 py-2 border-bottom"><span>{{ $p->user->full_name }} · {{ ucfirst($p->type) }}</span><span><x-money :amount="$p->amount" /> <x-status-badge :status="$p->status" /></span></li>
                    @empty
                        <li class="text-secondary">No payments recorded.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="surface p-3 p-md-4">
                <h2 class="h5">Actions</h2>
                @if($order->status === 'ready')
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mb-2">@csrf @method('PATCH')<input type="hidden" name="status" value="out_for_delivery"><button class="btn btn-primary w-100"><i class="bi bi-truck" aria-hidden="true"></i>Picked up, out for delivery</button></form>
                @elseif($order->status === 'out_for_delivery')
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mb-2">@csrf @method('PATCH')<input type="hidden" name="status" value="delivered"><button class="btn btn-primary w-100"><i class="bi bi-check2-circle" aria-hidden="true"></i>Mark delivered</button></form>
                @elseif(in_array($order->status, ['paid', 'preparing']))
                    <p class="small text-secondary">Waiting for the store to prepare the gift.</p>
                @endif
                @if($order->isCancellable())
                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" data-confirm="Cancel order {{ $order->number() }}? Everyone who paid will be refunded in full.">@csrf @method('PATCH')
                        <button class="btn btn-light text-danger w-100">Cancel and refund</button>
                    </form>
                @endif
                <dl class="row small mt-3 mb-0">
                    <dt class="col-6 fw-normal text-secondary">Gift</dt><dd class="col-6 text-end"><x-money :amount="$order->product_price" /></dd>
                    <dt class="col-6 fw-normal text-secondary">Delivery</dt><dd class="col-6 text-end"><x-money :amount="$order->delivery_fee" /></dd>
                    <dt class="col-6 fw-normal text-secondary">Paid</dt><dd class="col-6 text-end">{{ $order->paid_at?->format('j M Y H:i') }}</dd>
                    <dt class="col-6 fw-normal text-secondary">From</dt><dd class="col-6 text-end">{{ $order->group_gift_id ? 'Gift Together' : $order->sender?->full_name }}</dd>
                </dl>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
