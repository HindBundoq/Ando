<x-layouts.app :title="$profile->full_name">
    @php($viewer = auth()->user())
    <section class="aurora py-5">
        <div class="container container-wide d-flex flex-wrap align-items-center gap-4">
            <x-avatar :user="$profile" :size="112" class="shadow-sm border border-4 border-white" />
            <div class="flex-grow-1" style="min-width:0">
                <h1 class="section-title mb-0">{{ $profile->full_name }}</h1>
                <p class="text-secondary mb-2">{{ '@'.$profile->username }}</p>
                @if($profile->bio)<p class="mb-2" style="max-width:60ch">{{ $profile->bio }}</p>@endif
                <p class="mb-0 small">
                    <a href="{{ route('profiles.followers', $profile) }}" class="text-body text-decoration-none"><strong>{{ $profile->followers_count }}</strong> followers</a> ·
                    <a href="{{ route('profiles.following', $profile) }}" class="text-body text-decoration-none"><strong>{{ $profile->following_count }}</strong> following</a>
                </p>
            </div>
            <div class="d-flex gap-2">
                @if($isOwner)
                    <a href="{{ route('profile.edit') }}" class="btn btn-glass"><i class="bi bi-pencil" aria-hidden="true"></i>Edit profile</a>
                @elseif($viewer?->isPersonal())
                    @if($isFollowing)
                        <form method="POST" action="{{ route('follows.destroy', $profile) }}">@csrf @method('DELETE')<button class="btn btn-glass">Following <i class="bi bi-check2" aria-hidden="true"></i></button></form>
                    @else
                        <form method="POST" action="{{ route('follows.store', $profile) }}">@csrf<button class="btn btn-primary"><i class="bi bi-person-plus" aria-hidden="true"></i>Follow</button></form>
                    @endif
                @elseif(! $viewer)
                    <a href="{{ route('login') }}" class="btn btn-primary">Log in to follow</a>
                @endif
            </div>
        </div>
    </section>

    <div class="container container-wide py-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <h2 class="h4 mb-3">{{ $isOwner ? 'Your wishlist' : $profile->first_name."'s wishlist" }}</h2>
                @if(! $canView)
                    <x-empty icon="lock" title="Only followers can see this wishlist" text="Follow {{ $profile->first_name }} to see what they're wishing for." />
                @elseif($items->isEmpty())
                    <x-empty icon="heart" title="No wishes yet" :text="$isOwner ? 'Browse gifts and tap the heart to add them here.' : $profile->first_name.' has not added any wishes yet.'">
                        @if($isOwner)<a href="{{ route('products.index') }}" class="btn btn-primary">Discover gifts</a>@endif
                    </x-empty>
                @else
                    <div class="row g-3">
                        @foreach($items as $item)
                            <div class="col-sm-6 col-xl-4">@include('pages.user._wish-card', ['item' => $item, 'owner' => $isOwner])</div>
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="col-lg-4">
                <div class="surface p-3 p-lg-4">
                    <h2 class="h5 mb-3"><i class="bi bi-calendar-heart text-cherry" aria-hidden="true"></i> Upcoming occasions</h2>
                    @forelse($occasions as $o)
                        <div class="d-flex align-items-center gap-3 py-2 @if(!$loop->last) border-bottom @endif">
                            <div class="text-center rounded-3 bg-blush px-2 py-1" style="min-width:56px">
                                <div class="small fw-bold text-cherry">{{ $o['next']->format('M') }}</div>
                                <div class="fs-5 fw-bold lh-1">{{ $o['next']->format('j') }}</div>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $o['uo']->occasion->name }}</div>
                                <div class="small text-secondary">{{ $o['next']->isToday() ? 'Today' : 'in '.(int) now()->startOfDay()->diffInDays($o['next']).' days' }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">No occasions saved yet.</p>
                    @endforelse
                    @if($isOwner)<a href="{{ route('user-occasions.index') }}" class="btn btn-light w-100 mt-3">Manage my occasions</a>@endif
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
