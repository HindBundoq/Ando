{{-- Banner for stores that cannot sell yet. --}}
@if($store->status === 'pending')
    <div class="aurora p-4 mb-4 rounded-4"><h2 class="h5"><i class="bi bi-hourglass-split text-cherry" aria-hidden="true"></i> Your application is being reviewed</h2><p class="mb-0">We'll notify you as soon as {{ $store->name }} is approved. Meanwhile you can polish your <a href="{{ route('vendor.store.edit') }}">store profile</a>.</p></div>
@elseif($store->status === 'rejected')
    <div class="alert alert-danger"><strong>Your application needs changes.</strong> {{ $store->rejection_reason }} <a href="{{ route('vendor.store.edit') }}" class="alert-link">Update and resubmit</a></div>
@elseif($store->status === 'suspended')
    <div class="alert alert-danger"><strong>Your store is suspended.</strong> Your gifts are hidden. Please contact the toGift team.</div>
@elseif(! $store->hasActiveSubscription())
    <div class="alert alert-warning d-flex flex-wrap align-items-center gap-2"><span class="me-auto"><strong>Your subscription has ended.</strong> Your gifts are hidden from shoppers until you renew.</span><a href="{{ route('vendor.subscription') }}" class="btn btn-sm btn-primary">Renew now</a></div>
@endif
