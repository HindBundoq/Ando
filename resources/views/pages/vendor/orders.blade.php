<x-layouts.dashboard title="Orders">
    <div class="d-flex flex-wrap gap-2 mb-3" aria-label="Filter by status">
        @foreach(['' => 'All', 'paid' => 'New', 'preparing' => 'Preparing', 'ready' => 'Ready', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered'] as $key => $label)
            <a href="{{ route('vendor.orders.index', $key ? ['status' => $key] : []) }}" class="chip {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
    @if($orders->isEmpty())
        <x-empty icon="receipt" title="No orders here" text="New gift orders show up here as soon as they're paid." />
    @else
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-wishly">
                    <thead><tr><th scope="col">Order</th><th scope="col">Gift</th><th scope="col">For</th><th scope="col">Card message</th><th scope="col">Paid</th><th scope="col">Status</th><th scope="col">Next step</th></tr></thead>
                    <tbody>
                        @foreach($orders as $o)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $o->number() }}</td>
                                <td>{{ $o->product->name }}</td>
                                <td>{{ $o->recipient->first_name }}</td>
                                <td class="small" style="min-width:200px">{{ $o->gift_message ?: '—' }}</td>
                                <td class="text-nowrap small">{{ $o->paid_at?->format('j M, H:i') }}</td>
                                <td><x-status-badge :status="$o->status" /></td>
                                <td class="text-nowrap">
                                    @if(in_array($o->status, ['paid', 'preparing']))
                                        @php($next = $o->status === 'paid' ? 'preparing' : 'ready')
                                        <form method="POST" action="{{ route('vendor.orders.update', $o) }}">@csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $next }}">
                                            <button class="btn btn-sm btn-primary">{{ $next === 'preparing' ? 'Start preparing' : 'Mark ready' }}</button>
                                        </form>
                                    @else
                                        <span class="small text-secondary">{{ $o->status === 'ready' ? 'Waiting for pickup' : '—' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</x-layouts.dashboard>
