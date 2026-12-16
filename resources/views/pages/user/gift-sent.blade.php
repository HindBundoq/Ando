<x-layouts.app :title="__('Gift sent')">
    <div class="container py-5 text-center" style="max-width:640px">
        @if($payment->status === 'paid' && $order && ! in_array($order->status, ['cancelled', 'refunded']))
            <div data-celebrate class="pop-in d-inline-grid rounded-circle bg-gradient-brand mb-4" style="width:96px;height:96px;place-items:center"><i class="bi bi-gift-fill fs-1" aria-hidden="true"></i></div>
            <h1 class="section-title">{{ __('Your gift is on its way!') }}</h1>
            <p class="lead-muted">{{ __("We've told :name a surprise is coming. :product will be prepared and delivered soon.", ['name' => $order->recipient->first_name, 'product' => __($order->product->name)]) }}</p>
            <p class="small text-secondary">{{ __('Order :number', ['number' => $order->number()]) }}</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap mt-4">
                <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">{{ __('Track this gift') }}</a>
                <a href="{{ route('home') }}" class="btn btn-light">{{ __('Back home') }}</a>
            </div>
        @elseif($payment->status === 'refunded' || ($order && in_array($order->status, ['cancelled', 'refunded'])))
            <i class="bi bi-arrow-counterclockwise display-3 text-secondary" aria-hidden="true"></i>
            <h1 class="h2 mt-3">{{ __('We couldn\'t complete this gift') }}</h1>
            <p class="lead-muted">{{ __('Someone else got there first or it just sold out. Your payment was refunded in full.') }}</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">{{ __('Find another gift') }}</a>
        @else
            <div class="spinner-border text-primary mb-3" role="status"><span class="visually-hidden">{{ __('Loading') }}</span></div>
            <h1 class="h2">{{ __('Confirming your payment…') }}</h1>
            <p class="lead-muted">{{ __('This usually takes a few seconds.') }}</p>
            <a href="{{ url()->current() }}" class="btn btn-light">{{ __('Refresh') }}</a>
        @endif
    </div>
</x-layouts.app>
