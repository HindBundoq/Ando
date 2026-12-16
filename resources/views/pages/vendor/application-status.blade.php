<x-layouts.merchant :locale="$locale" :title="__('merchant.status')">
    <section class="merchant-container merchant-form-wrap">
        <a class="merchant-back" href="{{ route('vendor.apply', ['lang' => $locale]) }}">{{ __('merchant.back') }}</a>
        <div class="merchant-card merchant-form merchant-status">
            @if(session('success'))<p role="status" class="alert alert-success">{{ session('success') }}</p>@endif
            <span class="merchant-card-icon"><i class="bi bi-{{ $store->isApproved() ? 'check-circle' : ($store->status === 'pending' ? 'hourglass-split' : 'info-circle') }}" aria-hidden="true"></i></span>
            <h1>{{ __('merchant.'.$store->status) }}</h1>
            <strong>{{ $store->name }}</strong>
            <p>{{ __('merchant.'.$store->status.'_desc') }}</p>
            @if($store->status === 'rejected')
                <p>{{ __('merchant.reason') }}: {{ $store->rejection_reason }}</p>
                <a class="merchant-button merchant-button--primary" href="{{ route('vendor.application', ['lang' => $locale, 'edit' => 1]) }}">{{ __('merchant.edit') }}</a>
            @elseif($store->isApproved())
                <a class="merchant-button merchant-button--primary" href="{{ route('vendor.dashboard') }}">{{ __('merchant.dashboard') }}</a>
            @endif
            <a class="merchant-button merchant-button--outline" href="{{ route('feed') }}">{{ __('merchant.home') }}</a>
        </div>
    </section>
</x-layouts.merchant>
