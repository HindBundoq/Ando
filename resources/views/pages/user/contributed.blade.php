<x-layouts.app title="Thank you">
    <div class="container py-5 text-center" style="max-width:640px">
        @php($g = $groupGift)
        @if($payment->status === 'paid')
            <div data-celebrate class="pop-in d-inline-grid rounded-circle bg-gradient-brand mb-4" style="width:96px;height:96px;place-items:center"><i class="bi bi-people-fill fs-1" aria-hidden="true"></i></div>
            <h1 class="section-title">You chipped in <x-money :amount="$payment->amount" />!</h1>
            <p class="lead-muted">{{ $g->status === 'completed' ? 'That completed the gift! It is now being prepared for '.$g->wishlistItem->user->first_name.'.' : 'The gift for '.$g->wishlistItem->user->first_name.' is '.$g->progressPercent().'% funded.' }}</p>
        @elseif($payment->status === 'refunded')
            <i class="bi bi-arrow-counterclockwise display-3 text-secondary" aria-hidden="true"></i>
            <h1 class="h2 mt-3">Your contribution was refunded</h1>
            <p class="lead-muted">The group gift closed before your payment arrived. The full amount is on its way back to you.</p>
        @else
            <div class="spinner-border text-primary mb-3" role="status"><span class="visually-hidden">Loading</span></div>
            <h1 class="h2">Confirming your payment…</h1>
            <a href="{{ url()->current() }}" class="btn btn-light">Refresh</a>
        @endif
        <div class="mt-4"><a href="{{ route('group-gifts.show', $g) }}" class="btn btn-primary">See the group gift</a></div>
    </div>
</x-layouts.app>
