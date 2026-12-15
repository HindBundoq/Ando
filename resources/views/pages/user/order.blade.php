<x-layouts.app :title="'Order '.$order->number()">
    @php($viewer = auth()->user())
    @php($isRecipient = $order->recipient_id === $viewer->id)
    @php($steps = ['paid' => 'Paid', 'preparing' => 'Preparing', 'ready' => 'Ready', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered'])
    @php($current = array_search($order->status, array_keys($steps)))
    <div class="container py-5" style="max-width:880px">
        <a href="{{ route('orders.index') }}" class="small fw-semibold"><i class="bi bi-arrow-left" aria-hidden="true"></i> All orders</a>
        <div class="d-flex flex-wrap align-items-center gap-3 mt-2 mb-4">
            <h1 class="h2 mb-0 me-auto">{{ $order->product->name }}</h1>
            <x-status-badge :status="$order->status" />
        </div>
        <div class="surface p-3 p-md-4 mb-4">
            @if($current !== false)
                <ol class="list-unstyled d-flex justify-content-between position-relative mb-0" aria-label="Delivery progress">
                    @foreach($steps as $key => $label)
                        @php($done = $loop->index <= $current)
                        <li class="text-center flex-fill" @if($loop->index === $current) aria-current="step" @endif>
                            <span class="d-inline-grid rounded-circle mb-1 {{ $done ? 'bg-gradient-brand' : 'bg-light text-secondary' }}" style="width:36px;height:36px;place-items:center"><i class="bi bi-{{ $done ? 'check-lg' : 'circle' }}" aria-hidden="true"></i></span>
                            <span class="d-block small {{ $done ? 'fw-semibold' : 'text-secondary' }}">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="mb-0">This order was {{ $order->status }}{{ $order->cancelled_at ? ' on '.$order->cancelled_at->format('j M Y') : '' }}. Any payment has been refunded in full.</p>
            @endif
        </div>
        <div class="row g-4">
            <div class="col-md-7">
                <div class="surface p-3 p-md-4 h-100">
                    <h2 class="h5">Gift details</h2>
                    <dl class="row small mb-0">
                        <dt class="col-5 fw-normal text-secondary">Order</dt><dd class="col-7">{{ $order->number() }}</dd>
                        <dt class="col-5 fw-normal text-secondary">From</dt><dd class="col-7">{{ $order->group_gift_id ? 'A group of friends' : $order->sender?->full_name }}</dd>
                        <dt class="col-5 fw-normal text-secondary">To</dt><dd class="col-7">{{ $order->recipient->full_name }}</dd>
                        <dt class="col-5 fw-normal text-secondary">Store</dt><dd class="col-7">{{ $order->product->store->name }}</dd>
                        @unless($isRecipient)
                            <dt class="col-5 fw-normal text-secondary">Total paid</dt><dd class="col-7"><x-money :amount="\App\Support\Money::fromFils($order->totalFils())" /></dd>
                        @endunless
                        @if($order->delivered_at)<dt class="col-5 fw-normal text-secondary">Delivered</dt><dd class="col-7">{{ $order->delivered_at->format('j M Y') }}</dd>@endif
                    </dl>
                    @if($order->gift_message)
                        <blockquote class="bg-blush rounded-4 p-3 mt-3 mb-0 fst-italic">"{{ $order->gift_message }}"</blockquote>
                    @endif
                </div>
            </div>
            <div class="col-md-5">
                <div class="surface p-3 p-md-4 h-100">
                    <h2 class="h5">Your review</h2>
                    @if($review)
                        <p class="mb-1" aria-label="{{ $review->rating }} out of 5">@for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning" aria-hidden="true"></i>@endfor</p>
                        @if($review->comment)<p>{{ $review->comment }}</p>@endif
                        <x-status-badge :status="$review->moderation_status" />
                        @if($review->moderation_status === 'rejected')
                            <p class="small text-secondary mt-2">Your review didn't meet our guidelines. You can edit and resubmit it.</p>
                            @include('pages.user._review-form', ['action' => route('reviews.update', $review), 'method' => 'PATCH', 'review' => $review])
                        @endif
                    @elseif($canReview)
                        @include('pages.user._review-form', ['action' => route('reviews.store', $order), 'method' => 'POST', 'review' => null])
                    @else
                        <p class="text-secondary small mb-0">{{ $isRecipient ? 'You can review this gift once it has been delivered.' : 'Reviews are written by the person who received the gift.' }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
