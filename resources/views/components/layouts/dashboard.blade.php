@props(['title', 'area' => 'vendor', 'actions' => null])
@php
    $user = auth()->user();
    $links = $area === 'admin' ? [
        ['Overview', 'admin.dashboard', 'speedometer2', null],
        ['heading' => 'Marketplace'],
        ['Stores', 'admin.stores.index', 'shop', \App\Models\Store::where('status', 'pending')->count()],
        ['Gifts', 'admin.products.index', 'gift', null],
        ['Categories', 'admin.categories.index', 'grid', null],
        ['Occasions', 'admin.occasions.index', 'calendar-event', null],
        ['heading' => 'Operations'],
        ['Orders & delivery', 'admin.orders.index', 'truck', \App\Models\Order::where('status', 'ready')->count()],
        ['Group gifts', 'admin.group-gifts.index', 'people', null],
        ['Reviews', 'admin.reviews.index', 'chat-square-heart', \App\Models\Review::where('moderation_status', 'flagged')->count()],
        ['Users', 'admin.users.index', 'person-lines-fill', null],
    ] : [
        ['Overview', 'vendor.dashboard', 'speedometer2', null],
        ['Gifts', 'vendor.products.index', 'gift', null],
        ['Orders', 'vendor.orders.index', 'receipt', $user->store ? \App\Models\Order::where('status', 'paid')->whereHas('product', fn ($q) => $q->where('store_id', $user->store->id))->count() : null],
        ['Store profile', 'vendor.store.edit', 'shop-window', null],
        ['Subscription', 'vendor.subscription', 'credit-card-2-front', null],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $title])
    @vite('resources/js/dashboard.js')
</head>
<body>
    <a href="#main" class="skip-link">Skip to content</a>
    <div class="dash" data-dash>
        <aside class="dash-sidebar" aria-label="{{ ucfirst($area) }} navigation">
            <a href="{{ route($area === 'admin' ? 'admin.dashboard' : 'vendor.dashboard') }}" class="text-decoration-none"><x-logo light /></a>
            @foreach($links as $link)
                @if(isset($link['heading']))
                    <div class="dash-heading">{{ $link['heading'] }}</div>
                @else
                    @php([$label, $route, $icon, $badge] = $link)
                    @php($active = request()->routeIs(str_replace('.index', '', $route).'*') && ($route !== 'vendor.dashboard' && $route !== 'admin.dashboard' || request()->routeIs($route)))
                    <a href="{{ route($route) }}" class="dash-link @if($active) active @endif" @if($active) aria-current="page" @endif title="{{ $label }}">
                        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i><span class="dash-label">{{ $label }}</span>
                        @if($badge)<span class="badge rounded-pill bg-light text-dark">{{ $badge }}</span>@endif
                    </a>
                @endif
            @endforeach
            <div class="mt-auto pt-3 d-grid gap-1">
                <a href="{{ route('home') }}" class="dash-link" title="View site"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span class="dash-label">View Wishly</span></a>
                <a href="{{ route('profile.edit') }}" class="dash-link" title="Settings"><i class="bi bi-gear" aria-hidden="true"></i><span class="dash-label">Settings</span></a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="dash-link w-100 border-0 bg-transparent" title="Log out"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><span class="dash-label">Log out</span></button>
                </form>
            </div>
        </aside>
        <div class="dash-main">
            <div class="dash-topbar">
                <button class="btn btn-light btn-icon d-lg-none" data-sidebar-open aria-label="Open navigation"><i class="bi bi-list" aria-hidden="true"></i></button>
                <button class="btn btn-light btn-icon d-none d-lg-inline-flex" data-sidebar-collapse aria-expanded="true" aria-label="Collapse sidebar"><i class="bi bi-layout-sidebar" aria-hidden="true"></i></button>
                <h1 class="h3 mb-0 me-auto">{{ $title }}</h1>
                {{ $actions }}
                @php($unread = $user->unreadNotifications()->count())
                <a href="{{ route('notifications.index') }}" class="btn btn-light btn-icon position-relative" aria-label="Notifications{{ $unread ? ", $unread unread" : '' }}">
                    <i class="bi bi-bell" aria-hidden="true"></i>@if($unread)<span class="nav-badge">{{ $unread }}</span>@endif
                </a>
                <x-avatar :user="$user" :size="40" />
            </div>
            <main id="main" tabindex="-1" class="page-enter">{{ $slot }}</main>
        </div>
        <div class="d-lg-none" data-sidebar-backdrop></div>
    </div>
    @include('partials.flash')
    @include('partials.confirm-modal')
</body>
</html>
