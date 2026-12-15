<x-layouts.app :title="'Gift Together for '.$recipient->first_name">
    @php($viewer = auth()->user())
    <div class="container container-wide py-5">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5">
                <div class="gift-card__media" style="border-radius:var(--wl-radius-xl);aspect-ratio:1">
                    <x-product-image :product="$product" />
                    <span class="gift-card__ribbon"></span>
                </div>
            </div>
            <div class="col-lg-7">
                <x-status-badge :status="$groupGift->status" class="mb-2" />
                <h1 class="section-title mb-1">{{ $product->name }}</h1>
                <p class="lead-muted">A Gift Together for <a href="{{ route('profiles.show', $recipient) }}">{{ $recipient->full_name }}</a>, started by {{ $groupGift->creator->first_name }}</p>

                <div class="surface p-3 p-md-4 mb-3">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <div><span class="fs-2 fw-bold text-cherry"><x-money :amount="$collected" /></span> <span class="text-secondary">of <x-money :amount="$target" /></span></div>
                        <span class="fw-bold" data-count="{{ $groupGift->progressPercent() }}">{{ $groupGift->progressPercent() }}</span><span class="fw-bold">%</span>
                    </div>
                    <div class="progress-gift mb-2" role="progressbar" aria-label="Funding progress" aria-valuenow="{{ $groupGift->progressPercent() }}" aria-valuemin="0" aria-valuemax="100"><span style="width:{{ $groupGift->progressPercent() }}%"></span></div>
                    <p class="small text-secondary mb-0">
                        {{ $contributors->count() }} {{ Str::plural('friend', $contributors->count()) }} chipped in
                        @if($groupGift->isFunding()) · closes {{ $groupGift->deadline_at->format('j M, g:i A') }} ({{ $groupGift->deadline_at->diffForHumans() }}) @endif
                        @if((float) $held > 0) · <x-money :amount="$held" /> being paid right now @endif
                    </p>
                </div>

                @if($groupGift->isFunding())
                    @if($viewer?->isPersonal() && $viewer->id !== $recipient->id)
                        @if(! $product->isAvailable())
                            <div class="alert alert-warning">This gift is unavailable for the moment, so contributions are paused. Your friends' money is safe.</div>
                        @elseif((float) $remaining > 0)
                            <form method="POST" action="{{ route('group-gifts.contribute', $groupGift) }}" class="surface p-3 p-md-4 mb-3">
                                @csrf
                                <label for="amount" class="form-label">Your share (JOD)</label>
                                <div class="d-flex flex-wrap gap-2 mb-2" role="group" aria-label="Quick amounts">
                                    @foreach([5, 10, 20] as $q)
                                        @if($q <= (float) $remaining)<button type="button" class="chip" onclick="document.getElementById('amount').value='{{ number_format($q, 3, '.', '') }}'">{{ $q }} JOD</button>@endif
                                    @endforeach
                                    <button type="button" class="chip" onclick="document.getElementById('amount').value='{{ $remaining }}'">Complete it · {{ $remaining }} JOD</button>
                                </div>
                                <div class="d-flex gap-2">
                                    <input id="amount" type="number" name="amount" step="0.010" min="{{ $minContribution }}" max="{{ $remaining }}" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" required aria-describedby="amount-help">
                                    <button class="btn btn-primary flex-shrink-0">Chip in</button>
                                </div>
                                <div id="amount-help" class="form-text">From {{ $minContribution }} JOD up to the {{ $remaining }} JOD still needed. If the deadline passes before it's fully funded, everyone is refunded automatically.</div>
                                @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </form>
                        @else
                            <div class="alert alert-info">Fully covered, just waiting for the last payments to confirm.</div>
                        @endif
                    @elseif($viewer?->id === $recipient->id)
                        <div class="alert alert-light border">Shh, it's a surprise in the making. You'll be notified when it's on its way.</div>
                    @elseif(! $viewer)
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Log in to chip in</a>
                    @endif
                    @if($viewer?->id === $groupGift->creator_id)
                        <form method="POST" action="{{ route('group-gifts.destroy', $groupGift) }}" data-confirm="Cancel this Gift Together? Everyone who chipped in will be refunded in full.">@csrf @method('DELETE')
                            <button class="btn btn-link text-danger px-0">Cancel Gift Together and refund everyone</button>
                        </form>
                    @endif
                @elseif($groupGift->status === 'completed')
                    <div class="alert alert-success" data-celebrate><i class="bi bi-gift-fill me-1" aria-hidden="true"></i> Fully funded! The gift is on its way to {{ $recipient->first_name }}.</div>
                @else
                    <div class="alert alert-secondary">This Gift Together was cancelled and everyone was refunded.</div>
                @endif

                <h2 class="h5 mt-4">Who chipped in</h2>
                <ul class="list-unstyled mb-0">
                    @forelse($contributors as $c)
                        <li class="d-flex align-items-center gap-2 py-2 border-bottom">
                            <x-avatar :user="$c->user" :size="32" /><span class="flex-grow-1">{{ $c->user->first_name }}</span>
                            <span class="small text-secondary">{{ $c->paid_at?->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="text-secondary">Be the first to chip in.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-layouts.app>
