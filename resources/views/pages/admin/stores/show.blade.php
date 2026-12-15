<x-layouts.dashboard :title="$store->name" area="admin">
    <x-slot:actions><x-status-badge :status="$store->status" /></x-slot:actions>
    <div class="row g-3" style="max-width:1100px">
        <div class="col-lg-7">
            <div class="surface p-3 p-md-4 h-100">
                <h2 class="h5">Application</h2>
                <dl class="row small mb-0">
                    <dt class="col-sm-4 fw-normal text-secondary">Owner</dt><dd class="col-sm-8">{{ $store->owner->full_name }} · {{ $store->owner->email }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Phone</dt><dd class="col-sm-8">{{ $store->phone }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Address</dt><dd class="col-sm-8">{{ $store->address }}, {{ $store->governorate }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Applied</dt><dd class="col-sm-8">{{ $store->created_at->format('j M Y') }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Gifts</dt><dd class="col-sm-8">{{ $store->products_count }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Subscription</dt><dd class="col-sm-8">{{ $store->subscription_ends_at ? 'until '.$store->subscription_ends_at->format('j M Y') : 'Not started' }}</dd>
                    <dt class="col-sm-4 fw-normal text-secondary">Document</dt>
                    <dd class="col-sm-8">@if($store->document_path)<a href="{{ route('admin.stores.document', $store) }}"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i> Download registration</a>@else<span class="text-secondary">Not uploaded</span>@endif</dd>
                    @if($store->rejection_reason)<dt class="col-sm-4 fw-normal text-secondary">Last rejection</dt><dd class="col-sm-8">{{ $store->rejection_reason }}</dd>@endif
                </dl>
                @if($store->description)<p class="mt-3 mb-0">{{ $store->description }}</p>@endif
            </div>
        </div>
        <div class="col-lg-5">
            <div class="surface p-3 p-md-4">
                <h2 class="h5">Decision</h2>
                @if(in_array($store->status, ['pending', 'suspended', 'rejected']))
                    <form method="POST" action="{{ route('admin.stores.approve', $store) }}" class="mb-3">@csrf @method('PATCH')
                        <button class="btn btn-primary w-100"><i class="bi bi-patch-check" aria-hidden="true"></i>{{ $store->status === 'suspended' ? 'Reinstate store' : 'Approve store' }}</button>
                    </form>
                @endif
                @if($store->status === 'pending')
                    <form method="POST" action="{{ route('admin.stores.reject', $store) }}">@csrf @method('PATCH')
                        <x-field name="rejection_reason" type="textarea" label="Reason for rejection" rows="3" required help="The vendor sees this and can fix and resubmit." />
                        <button class="btn btn-light w-100">Reject application</button>
                    </form>
                @endif
                @if($store->status === 'approved')
                    <form method="POST" action="{{ route('admin.stores.suspend', $store) }}" data-confirm="Suspend {{ $store->name }}? All its gifts will be hidden.">@csrf @method('PATCH')
                        <button class="btn btn-light text-danger w-100">Suspend store</button>
                    </form>
                    <a href="{{ route('stores.show', $store) }}" class="btn btn-link w-100 mt-2">View public page</a>
                @endif
            </div>
        </div>
    </div>
</x-layouts.dashboard>
