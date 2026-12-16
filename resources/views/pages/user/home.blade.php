<x-layouts.app :title="__('Home')">
    @php($user = auth()->user())
    <div class="container container-wide account-page account-feed">
        <section class="account-hero" aria-labelledby="account-home-title">
            <div class="account-hero__content">
                <h1 id="account-home-title">{{ __('Hi :name, who are we celebrating?', ['name' => $user->first_name]) }}</h1>
                <p>{{ __('Find thoughtful gifts and celebrate the people who matter to you.') }}</p>
                <div class="account-actions">
                    <a href="{{ route('products.index') }}" class="btn account-btn account-btn--red"><i class="bi bi-gift" aria-hidden="true"></i>{{ __('Discover gifts') }}</a>
                    <a href="{{ route('wishlist.index') }}" class="btn account-btn account-btn--light"><i class="bi bi-heart" aria-hidden="true"></i>{{ __('My wishlist') }}</a>
                </div>
            </div>
            <div class="account-hero__metric">
                <span class="account-hero__metric-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                <div>
                    <strong>{{ $friendCount }}</strong>
                    <span>{{ __('Friends you follow') }}</span>
                </div>
                <button type="button" class="account-hero__link" data-bs-toggle="modal" data-bs-target="#wishlySearch">
                    {{ __('Find friends') }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </section>

        @unless($user->canReceiveGifts())
            <section class="account-delivery" aria-labelledby="delivery-title">
                <span class="account-icon"><i class="bi bi-truck" aria-hidden="true"></i></span>
                <div class="account-delivery__text">
                    <h2 id="delivery-title">{{ __('Add delivery details') }}</h2>
                    <p>{{ __('Add your delivery details so friends can send you gifts. Your address stays private.') }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="btn account-btn account-btn--green">{{ __('Add details') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </section>
        @endunless

        <div class="account-feed__columns">
            <div class="account-feed__main">
                @if($groupGifts->isNotEmpty())
                    <section class="account-panel mb-4" aria-labelledby="gt-title">
                        <h2 class="account-heading" id="gt-title"><i class="bi bi-people-fill" aria-hidden="true"></i> {{ __('Gifts your friends are wrapping together') }}</h2>
                        <div class="row g-3">
                            @foreach($groupGifts as $g)
                                <div class="col-md-6">
                                    <a href="{{ route('group-gifts.show', $g) }}" class="account-minicard">
                                        <span class="account-minicard__image"><x-product-image :product="$g->wishlistItem->product" alt="" class="w-100 h-100 object-fit-cover" /></span>
                                        <span class="account-minicard__body">
                                            <span class="fw-semibold d-block">{{ __($g->wishlistItem->product->name) }}</span>
                                            <span class="small text-secondary d-block mb-2">{{ __('For :name', ['name' => $g->wishlistItem->user->first_name]) }} · {{ __('Ends :time', ['time' => $g->deadline_at->locale(app()->getLocale())->diffForHumans()]) }}</span>
                                            <span class="progress-gift d-block"><span style="width:{{ $g->progressPercent() }}%"></span></span>
                                        </span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section class="account-panel" aria-labelledby="wishes-title">
                    <h2 class="account-heading" id="wishes-title"><i class="bi bi-heart" aria-hidden="true"></i>{{ __("New on your friends' wishlists") }}</h2>
                    @if($wishes->isEmpty())
                        <x-empty class="account-empty" icon="people"
                                 :title="$friendCount ? __('No new wishes yet') : __('Follow friends to see their wishes')"
                                 :text="$friendCount ? __('Your friends’ new wishes will appear here.') : __('Find your friends or share your profile so they can find you.')">
                            <div class="account-actions justify-content-center">
                                <button type="button" class="btn account-btn account-btn--green" data-bs-toggle="modal" data-bs-target="#wishlySearch"><i class="bi bi-search" aria-hidden="true"></i>{{ __('Find friends') }}</button>
                                <a href="{{ route('profiles.show', $user) }}" class="btn account-btn account-btn--outline">{{ __('View my profile link') }}</a>
                            </div>
                        </x-empty>
                    @else
                        <div class="row g-3">
                            @foreach($wishes as $item)
                                <div class="col-sm-6 col-xl-4">
                                    <p class="small mb-2"><a href="{{ route('profiles.show', $item->user) }}" class="fw-semibold text-body text-decoration-none"><x-avatar :user="$item->user" :size="22" /> <bdi>{{ $item->user->first_name }}</bdi></a> <span class="text-secondary">{{ __('wished for') }}</span></p>
                                    @include('pages.user._wish-card', ['item' => $item, 'owner' => false])
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <aside class="account-panel account-upcoming" aria-labelledby="upcoming-title">
                <h2 class="account-heading" id="upcoming-title"><i class="bi bi-calendar-heart" aria-hidden="true"></i>{{ __('Next 60 days') }}</h2>
                @forelse($upcoming as $o)
                    <a href="{{ route('profiles.show', $o['uo']->user) }}" class="account-upcoming__row">
                        <span class="account-date">
                            <small>{{ $o['next']->locale(app()->getLocale())->translatedFormat('M') }}</small>
                            <strong>{{ $o['next']->format('j') }}</strong>
                        </span>
                        <span class="flex-grow-1">
                            <span class="d-block fw-semibold">{{ __($o['uo']->occasion->name) }}</span>
                            <span class="small text-secondary"><bdi>{{ $o['uo']->user->first_name }}</bdi> · {{ $o['next']->isToday() ? __('Today!') : __('In :days days', ['days' => (int) now()->startOfDay()->diffInDays($o['next'])]) }}</span>
                        </span>
                        <x-avatar :user="$o['uo']->user" :size="36" />
                    </a>
                @empty
                    <div class="account-upcoming__empty">
                        <span class="account-icon"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
                        <p>{{ __("No friends' occasions in the next 60 days.") }}</p>
                    </div>
                @endforelse
                <a href="{{ route('user-occasions.index') }}" class="btn account-btn account-btn--outline w-100 mt-3"><i class="bi bi-calendar-plus" aria-hidden="true"></i>{{ __('Manage my occasions') }}</a>
            </aside>
        </div>

        <section class="account-suggestions" aria-labelledby="suggestions-title">
            <div class="account-section-head">
                <h2 class="account-heading mb-0" id="suggestions-title">{{ __('Gift ideas for you') }}</h2>
                <a href="{{ route('products.index') }}" class="account-text-link">{{ __('View all gifts') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            @if($suggestions->isNotEmpty())
                <div class="row g-3 g-lg-4">
                    @foreach($suggestions as $p)
                        <div class="col-6 col-lg-3"><x-gift-card :product="$p" :show-wish="false" /></div>
                    @endforeach
                </div>
            @else
                <x-empty class="account-empty" :title="__('Gifts are on their way')" :text="__('Check back soon.')" />
            @endif
            <a href="{{ route('chat.index') }}" class="account-assistant-link">
                <span class="account-icon"><i class="bi bi-stars" aria-hidden="true"></i></span>
                <span class="fw-semibold">{{ __('Ask for a personal suggestion') }}</span>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </section>
    </div>
</x-layouts.app>
