<x-layouts.app :title="__('Send a gift')">
    <div class="container py-5" style="max-width:980px">
        <a href="{{ route('products.show', $product) }}" class="small fw-semibold"><i class="bi bi-arrow-left" aria-hidden="true"></i> {{ __('Back to gift') }}</a>
        <h1 class="section-title mt-2 mb-4">{{ __('Send this gift') }}</h1>
        @error('gift')<div class="alert alert-danger">{{ $message }}</div>@enderror
        <div class="row g-4">
            <div class="col-lg-7">
                <form method="POST" action="{{ route('gifts.store', $product) }}" class="surface p-3 p-md-4" id="gift-form">
                    @csrf
                    @if($item)<input type="hidden" name="item" value="{{ $item->id }}">@endif
                    @if($recipient)
                        <input type="hidden" name="recipient" value="{{ $recipient->username }}">
                        <p class="form-label mb-2">{{ __('Sending to') }}</p>
                        <div class="d-flex align-items-center gap-3 mb-3 p-2 rounded-4 bg-blush">
                            <x-avatar :user="$recipient" :size="48" />
                            <div><div class="fw-semibold">{{ $recipient->full_name }}</div><div class="small text-secondary">{{ $item ? __('From their wishlist') : '@'.$recipient->username }}</div></div>
                        </div>
                        @unless($recipient->canReceiveGifts())
                            <div class="alert alert-warning">{{ __(':name hasn\'t added delivery details yet, so gifts can\'t be sent right now.', ['name' => $recipient->first_name]) }}</div>
                        @endunless
                    @else
                        <x-field name="recipient" type="select" :label="__('Who is it for?')" required>
                            <option value="">{{ __('Choose a friend you follow') }}</option>
                            @foreach($friends as $f)<option value="{{ $f->username }}" @selected(old('recipient') === $f->username) @disabled(! $f->canReceiveGifts())>{{ $f->full_name }}{{ $f->canReceiveGifts() ? '' : ' '.__('(no delivery details yet)') }}</option>@endforeach
                        </x-field>
                        @if($friends->isEmpty())<p class="small text-secondary">{{ __('Follow friends first to send them gifts.') }}</p>@endif
                    @endif
                    <x-field name="gift_message" type="textarea" :label="__('Gift message')" :help="__('Printed on a card with the gift. Up to 500 characters.')" maxlength="500" :placeholder="__('Happy birthday! Hope this makes you smile.')" />
                    <p class="small text-secondary"><i class="bi bi-shield-lock" aria-hidden="true"></i> {{ __('The recipient\'s address is never shown to you or the store. You\'ll pay securely with Stripe.') }}</p>
                    <button class="btn btn-primary btn-lg w-100" @disabled($recipient && ! $recipient->canReceiveGifts())><i class="bi bi-lock" aria-hidden="true"></i>{{ __('Continue to payment') }} · <x-money :amount="$total" /></button>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="surface p-3 p-md-4 position-sticky" style="top:96px">
                    <div class="d-flex gap-3 mb-3">
                        <span class="rounded-4 overflow-hidden flex-shrink-0" style="width:84px;height:84px"><x-product-image :product="$product" alt="" class="w-100 h-100 object-fit-cover" /></span>
                        <div><div class="fw-semibold">{{ __($product->name) }}</div><div class="small text-secondary">{{ $product->store->name }}</div></div>
                    </div>
                    <dl class="row mb-0 small">
                        <dt class="col-7 fw-normal text-secondary">{{ __('Gift') }}</dt><dd class="col-5 text-end"><x-money :amount="$product->price" /></dd>
                        <dt class="col-7 fw-normal text-secondary">{{ __('Delivery') }}</dt><dd class="col-5 text-end"><x-money :amount="$deliveryFee" /></dd>
                        <dt class="col-7 border-top pt-2 fs-6">{{ __('Total') }}</dt><dd class="col-5 text-end border-top pt-2 fs-6 fw-bold text-cherry"><x-money :amount="$total" /></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
