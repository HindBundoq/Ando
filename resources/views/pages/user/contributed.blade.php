<x-layouts.app :title="__('Thank You')">
    <div class="container py-5 text-center" style="max-width:640px">
        @php($g = $groupGift)
        @if($payment->status === 'paid')
            <div data-celebrate class="pop-in d-inline-grid rounded-circle bg-gradient-brand mb-4" style="width:96px;height:96px;place-items:center"><i class="bi bi-people-fill fs-1" aria-hidden="true"></i></div>
            <h1 class="section-title">{{ __('You chipped in :amount!', ['amount' => str_replace(' JOD', ' '.__('JOD'), \App\Support\Money::format($payment->amount))]) }}</h1>
            <p class="lead-muted">{{ $g->status === 'completed' ? __('That completed the gift! It is now being prepared for :name.', ['name' => $g->wishlistItem->user->first_name]) : __('The gift for :name is :percent% funded.', ['name' => $g->wishlistItem->user->first_name, 'percent' => $g->progressPercent()]) }}</p>
        @elseif($payment->status === 'refunded')
            <i class="bi bi-arrow-counterclockwise display-3 text-secondary" aria-hidden="true"></i>
            <h1 class="h2 mt-3">{{ __('Your contribution was refunded') }}</h1>
            <p class="lead-muted">{{ __('The group gift closed before your payment arrived. The full amount is on its way back to you.') }}</p>
        @else
            <div class="spinner-border text-primary mb-3" role="status"><span class="visually-hidden">{{ __('Loading') }}</span></div>
            <h1 class="h2">{{ __('Confirming your payment…') }}</h1>
            <a href="{{ url()->current() }}" class="btn btn-light">{{ __('Refresh') }}</a>
        @endif
        <div class="mt-4"><a href="{{ route('group-gifts.show', $g) }}" class="btn btn-primary">{{ __('See the group gift') }}</a></div>
    </div>
</x-layouts.app>
