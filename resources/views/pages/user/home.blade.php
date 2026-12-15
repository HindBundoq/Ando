<x-layouts.app title="Home">
    @php($user = auth()->user())
    <div class="container container-wide py-4 py-lg-5">
        <section class="aurora p-4 p-lg-5 mb-4" style="border-radius:var(--wl-radius-xl)">
            <h1 class="display-font fw-bold mb-1" style="font-size:clamp(1.8rem,3.4vw,2.6rem)">Hi {{ $user->first_name }}, who are we celebrating?</h1>
            <p class="lead-muted mb-3">You follow {{ $friendCount }} {{ Str::plural('friend', $friendCount) }}. Here is what's coming up.</p>
            @unless($user->canReceiveGifts())
                <div class="glass p-3 d-flex flex-wrap align-items-center gap-3">
                    <i class="bi bi-truck fs-3 text-cherry" aria-hidden="true"></i>
                    <span class="flex-grow-1">Add your delivery details so friends can send you gifts. Your address stays private.</span>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Add delivery details</a>
                </div>
            @endunless
        </section>

        <div class="row g-4">
            <div class="col-lg-8">
                @if($groupGifts->isNotEmpty())
                    <section class="mb-5" aria-labelledby="gt-title">
                        <h2 class="h4 mb-3" id="gt-title"><i class="bi bi-people-fill text-cherry" aria-hidden="true"></i> Gifts your friends are wrapping together</h2>
                        <div class="row g-3">
                            @foreach($groupGifts as $g)
                                <div class="col-md-6">
                                    <a href="{{ route('group-gifts.show', $g) }}" class="surface d-flex gap-3 p-3 text-decoration-none text-body h-100">
                                        <span class="flex-shrink-0 rounded-4 overflow-hidden" style="width:72px;height:72px"><x-product-image :product="$g->wishlistItem->product" alt="" class="w-100 h-100 object-fit-cover" /></span>
                                        <span class="flex-grow-1" style="min-width:0">
                                            <span class="d-block fw-semibold text-truncate">{{ $g->wishlistItem->product->name }}</span>
                                            <span class="small text-secondary d-block mb-2">for {{ $g->wishlistItem->user->first_name }} · ends {{ $g->deadline_at->diffForHumans() }}</span>
                                            <span class="progress-gift d-block"><span style="width:{{ $g->progressPercent() }}%"></span></span>
                                        </span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section aria-labelledby="wishes-title">
                    <h2 class="h4 mb-3" id="wishes-title">New on your friends' wishlists</h2>
                    @if($wishes->isEmpty())
                        <x-empty icon="people" title="Follow friends to see their wishes" text="Search for friends by their profile link, or share yours so they can find you.">
                            <a href="{{ route('profiles.show', $user) }}" class="btn btn-primary">View my profile link</a>
                        </x-empty>
                    @else
                        <div class="row g-3">
                            @foreach($wishes as $item)
                                <div class="col-sm-6 col-xl-4">
                                    <p class="small mb-1"><a href="{{ route('profiles.show', $item->user) }}" class="fw-semibold text-body text-decoration-none"><x-avatar :user="$item->user" :size="22" /> {{ $item->user->first_name }}</a> <span class="text-secondary">wished for</span></p>
                                    @include('pages.user._wish-card', ['item' => $item, 'owner' => false])
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <aside class="col-lg-4">
                <div class="surface p-3 p-lg-4 mb-4">
                    <h2 class="h5 mb-3"><i class="bi bi-calendar-heart text-cherry" aria-hidden="true"></i> Next 60 days</h2>
                    @forelse($upcoming as $o)
                        <a href="{{ route('profiles.show', $o['uo']->user) }}" class="d-flex align-items-center gap-3 py-2 text-decoration-none text-body @if(!$loop->last) border-bottom @endif">
                            <x-avatar :user="$o['uo']->user" :size="44" />
                            <span class="flex-grow-1">
                                <span class="d-block fw-semibold">{{ $o['uo']->user->first_name }}'s {{ $o['uo']->occasion->name }}</span>
                                <span class="small text-secondary">{{ $o['next']->format('D j M') }} · {{ $o['next']->isToday() ? 'today' : 'in '.(int) now()->startOfDay()->diffInDays($o['next']).' days' }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="text-secondary mb-0">No friends' occasions in the next 60 days.</p>
                    @endforelse
                </div>
                <div class="surface p-3 p-lg-4">
                    <h2 class="h5 mb-3">Gift ideas for you</h2>
                    <div class="row g-2">
                        @foreach($suggestions as $p)
                            <div class="col-6"><x-gift-card :product="$p" :show-wish="false" /></div>
                        @endforeach
                    </div>
                    <a href="{{ route('chat.index') }}" class="btn btn-light w-100 mt-3"><i class="bi bi-stars" aria-hidden="true"></i>Ask for a personal suggestion</a>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
