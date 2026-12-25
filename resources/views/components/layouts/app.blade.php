@props(['title' => null, 'description' => null, 'bare' => false, 'heroNav' => false, 'navTone' => 'dark'])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    @include('partials.head', ['title' => $title, 'description' => $description])
</head>
<body class="christmas-storefront d-flex flex-column min-vh-100">
    <x-storefront-snow />
    <a href="#main" class="skip-link">{{ __('Skip to content') }}</a>
    @php($user = auth()->user())

    <header class="site-nav {{ $heroNav ? 'site-nav--overlay is-over-hero' : '' }}"
        @if($heroNav) data-hero-navbar data-nav-tone="{{ $navTone === 'light' ? 'light' : 'dark' }}" @endif>
        <nav class="navbar navbar-expand-lg nav-shell" aria-label="{{ __('Main') }}">
            <a href="{{ route('home') }}" class="navbar-brand p-0" aria-label="{{ __('toGift home') }}"><x-logo /></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="{{ __('Open menu') }}">
                <i class="bi bi-list fs-3" aria-hidden="true"></i>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-lg-auto gap-lg-1 align-items-lg-center">
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('home', 'feed')) active @endif" href="{{ route('home') }}" @if(request()->routeIs('home', 'feed')) aria-current="page" @endif>{{ __('Home') }}</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('products.*')) active @endif" href="{{ route('products.index') }}">{{ __('Discover') }}</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('occasions.*')) active @endif" href="{{ route('occasions.index') }}">{{ __('Occasions') }}</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('stores.*')) active @endif" href="{{ route('stores.index') }}">{{ __('Stores') }}</a></li>
                    @if($user?->isPersonal())
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('wishlist.*')) active @endif" href="{{ route('wishlist.index') }}">{{ __('My wishlist') }}</a></li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-2 flex-wrap flex-shrink-0 ms-lg-3">
                    <button type="button" class="btn btn-glass btn-icon nav-search" data-bs-toggle="modal" data-bs-target="#wishlySearch" aria-label="{{ __('Search') }}">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </button>
                    @guest
                    <form method="POST" action="{{ route('locale.update') }}" class="m-0">
                        @csrf
                        <button name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}" class="btn nav-language" type="submit" aria-label="{{ __('Language') }}">
                            <i class="bi bi-globe2" aria-hidden="true"></i>
                            {{ app()->getLocale() === 'ar' ? 'EN' : 'العربية' }}
                        </button>
                    </form>
                    @endguest
                    @auth
                        @if($user->isPersonal())
                            @php($messageUnread = \Illuminate\Support\Facades\DB::table('personal_messages')->where('recipient_id', $user->id)->whereNull('read_at')->count() + \Illuminate\Support\Facades\DB::table('store_messages')->where('customer_id', $user->id)->where('from_store', true)->whereNull('read_at')->count())
                            <a href="{{ route('messages.index') }}" class="btn btn-glass btn-icon position-relative" aria-label="{{ __('Messages') }}" title="{{ __('Messages') }}">
                                <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                @if($messageUnread)<span class="nav-badge">{{ $messageUnread > 9 ? '9+' : $messageUnread }}</span>@endif
                            </a>
                        @endif
                        @php($unread = $user->unreadNotifications()->count())
                        <a href="{{ route('notifications.index') }}" class="btn btn-glass btn-icon position-relative" aria-label="{{ __('Notifications') }}{{ $unread ? ' (' . $unread . ')' : '' }}">
                            <i class="bi bi-bell" aria-hidden="true"></i>
                            @if($unread)<span class="nav-badge">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
                        </a>
                        <div class="dropdown">
                            <button class="btn btn-glass d-flex align-items-center gap-2 px-2" data-bs-toggle="dropdown" aria-expanded="false" @if($user->isPersonal()) style="border-color:transparent; background:transparent; box-shadow:none" @endif>
                                <x-avatar :user="$user" :size="34" /> <span class="fw-semibold text-truncate" style="max-width:7rem">{{ $user->first_name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="border-radius:1rem;min-width:220px">
                                @if($user->isPersonal())

                            <li><a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ route('home') }}#my-activity"><i class="bi bi-grid" aria-hidden="true"></i>{{ __('My activity') }}</a></li>
                            <li><a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ route('profiles.show', $user) }}"><i class="bi bi-person" aria-hidden="true"></i>{{ __('My profile') }}</a></li>
                            <li><a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ route('user-occasions.index') }}"><i class="bi bi-calendar-heart" aria-hidden="true"></i>{{ __('My occasions') }}</a></li>
                            <li><a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ route('orders.index') }}"><i class="bi bi-box2-heart" aria-hidden="true"></i>{{ __('Gifts & orders') }}</a></li>
                            <li><a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ $user->store?->isApproved() ? route('vendor.dashboard') : route('vendor.apply') }}"><i class="bi bi-shop" aria-hidden="true"></i>{{ $user->store?->isApproved() ? __('merchant.dashboard') : __('merchant.join') }}</a></li>

                                @else
                                    <li><a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2" aria-hidden="true"></i>{{ __('Dashboard') }}</a></li>
                                @endif
                                <li><a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ route('profile.edit') }}"><i class="bi bi-gear" aria-hidden="true"></i>{{ __('Settings') }}</a></li>
                                <li>
                                    <form method="POST" action="{{ route('locale.update') }}" class="m-0">
                                        @csrf
                                        <button name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}" class="dropdown-item rounded-3 d-flex align-items-center gap-2" type="submit" aria-label="{{ __('Language') }}">
                                            <i class="bi bi-globe2" aria-hidden="true"></i>
                                            <span>{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</span>
                                        </button>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">@csrf
                                        <button class="dropdown-item rounded-3 d-flex align-items-center gap-2"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>{{ __('Log out') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-link text-decoration-none fw-semibold nav-login">{{ __('Log in') }}</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">{{ __('Start your wishlist') }}</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="main" class="flex-grow-1 {{ $bare || $heroNav ? '' : 'page-enter' }} {{ $heroNav ? 'has-hero-nav' : '' }}" tabindex="-1">
        {{ $slot }}
    </main>

    <x-storefront-footer />

    <x-global-search />
    @include('partials.flash')
    @include('partials.confirm-modal')
    @if($user?->isPersonal() && !request()->routeIs('chat.*'))
        <x-magical-assistant />
    @endif
    @stack('scripts')
</body>
</html>
