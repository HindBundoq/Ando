@props(['title' => null, 'description' => null, 'bare' => false, 'heroNav' => false, 'navTone' => 'dark'])
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $title, 'description' => $description])
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#main" class="skip-link">Skip to content</a>
    @php($user = auth()->user())

    <header class="site-nav {{ $heroNav ? 'site-nav--overlay is-over-hero' : '' }}"
        @if($heroNav) data-hero-navbar data-nav-tone="{{ $navTone === 'light' ? 'light' : 'dark' }}" @endif>
        <nav class="navbar navbar-expand-lg nav-shell" aria-label="Main">
            <a href="{{ $user?->isPersonal() ? route('feed') : route('home') }}" class="navbar-brand p-0 me-3" aria-label="Wishly home"><x-logo /></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Open menu">
                <i class="bi bi-list fs-3" aria-hidden="true"></i>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-lg-auto gap-lg-1">
                    @if($user?->isPersonal())
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('feed')) active @endif" href="{{ route('feed') }}" @if(request()->routeIs('feed')) aria-current="page" @endif>Home</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('products.*')) active @endif" href="{{ route('products.index') }}">Discover</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('occasions.*')) active @endif" href="{{ route('occasions.index') }}">Occasions</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('stores.*')) active @endif" href="{{ route('stores.index') }}">Stores</a></li>
                    @if($user?->isPersonal())
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('wishlist.*')) active @endif" href="{{ route('wishlist.index') }}">My wishlist</a></li>
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('chat.*')) active @endif" href="{{ route('chat.index') }}"><i class="bi bi-stars" aria-hidden="true"></i> Gift ideas</a></li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button type="button" class="btn btn-icon nav-search" data-bs-toggle="modal" data-bs-target="#wishlySearch" aria-label="{{ __('Search') }}">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </button>
                    @auth
                        @php($unread = $user->unreadNotifications()->count())
                        <a href="{{ route('notifications.index') }}" class="btn btn-glass btn-icon position-relative" aria-label="Notifications{{ $unread ? ", $unread unread" : '' }}">
                            <i class="bi bi-bell" aria-hidden="true"></i>
                            @if($unread)<span class="nav-badge">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
                        </a>
                        <div class="dropdown">
                            <button class="btn btn-glass d-flex align-items-center gap-2 ps-1 pe-3" data-bs-toggle="dropdown" aria-expanded="false">
                                <x-avatar :user="$user" :size="34" /> <span class="fw-semibold">{{ $user->first_name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="border-radius:1rem;min-width:220px">
                                @if($user->isPersonal())
                                    <li><a class="dropdown-item rounded-3" href="{{ route('profiles.show', $user) }}"><i class="bi bi-person me-2"></i>My profile</a></li>
                                    <li><a class="dropdown-item rounded-3" href="{{ route('user-occasions.index') }}"><i class="bi bi-calendar-heart me-2"></i>My occasions</a></li>
                                    <li><a class="dropdown-item rounded-3" href="{{ route('orders.index') }}"><i class="bi bi-box2-heart me-2"></i>Gifts &amp; orders</a></li>
                                @else
                                    <li><a class="dropdown-item rounded-3" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                @endif
                                <li><a class="dropdown-item rounded-3" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">@csrf
                                        <button class="dropdown-item rounded-3"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-link text-decoration-none fw-semibold nav-login">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Start your wishlist</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="main" class="flex-grow-1 {{ $bare || $heroNav ? '' : 'page-enter' }} {{ $heroNav ? 'has-hero-nav' : '' }}" tabindex="-1">
        {{ $slot }}
    </main>

    <footer class="site-footer mt-5">
        <div class="container container-wide py-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <x-logo light />
                    <p class="mt-3 mb-0" style="max-width:32ch">Gifts they actually wished for. Share a wishlist, remember the dates that matter and give together.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h2 class="h6 text-white">Explore</h2>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('products.index') }}">Discover gifts</a></li>
                        <li><a href="{{ route('occasions.index') }}">Occasions</a></li>
                        <li><a href="{{ route('stores.index') }}">Stores</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h2 class="h6 text-white">Wishly</h2>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('register') }}">Create a wishlist</a></li>
                        <li><a href="{{ route('vendor.apply') }}">Sell on Wishly</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h2 class="h6 text-white">Delivering across Jordan</h2>
                    <p class="mb-0">All 12 governorates. Recipients' addresses stay private; senders never see them.</p>
                </div>
            </div>
            <hr class="border-light opacity-25 my-4">
            <p class="small mb-0">&copy; {{ now()->year }} Wishly. Prices in Jordanian dinar (JOD).</p>
        </div>
    </footer>

    <x-global-search />
    @include('partials.flash')
    @include('partials.confirm-modal')
    @stack('scripts')
</body>
</html>
