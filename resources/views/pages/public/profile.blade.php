<x-layouts.app :title="$profile->full_name">
    @php($viewer = auth()->user())
    <div class="container pt-4" style="max-width:1100px">
        <section class="surface rounded-4 overflow-hidden border">
        <div class="overflow-hidden position-relative" style="height:clamp(150px,24vw,250px);background:linear-gradient(120deg,#123D2D,#780D30);border:1px solid #C9A45C">
            @if($profile->cover_path)
                <img src="{{ \App\Support\ImageStore::url($profile->cover_path) }}" alt="" class="w-100 h-100" style="object-fit:cover">
            @else
                <div class="h-100 d-flex align-items-center justify-content-center" style="color:#C9A45C"><i class="bi bi-gift display-1" aria-hidden="true"></i></div>
            @endif
            @if($isOwner)
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="position-absolute" style="top:12px;inset-inline-end:12px;z-index:2">
                    @csrf @method('PATCH')
                    <input type="hidden" name="settings_section" value="cover">
                    <input type="hidden" name="return_to_profile" value="1">
                    <input type="file" name="cover" id="profile-cover-upload" class="visually-hidden" accept="image/jpeg,image/png,image/webp" onchange="if(this.files.length) this.form.requestSubmit()">
                    <button type="button" class="btn btn-light rounded-circle shadow-sm" aria-label="{{ __('Cover photo') }}" title="{{ __('Cover photo') }}" onclick="document.getElementById('profile-cover-upload').click()"><i class="bi bi-pencil" aria-hidden="true"></i></button>
                </form>
            @endif
        </div>
        <div class="p-3 p-md-4 d-flex flex-column gap-3">
            <div class="position-relative align-self-start" style="margin-top:-76px;z-index:1">
                <x-avatar :user="$profile" :size="128" class="shadow-sm border border-4 border-white rounded-circle" />
                @if($isOwner)
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="position-absolute" style="bottom:0;inset-inline-end:0;z-index:2">
                    @csrf @method('PATCH')
                    <input type="hidden" name="settings_section" value="avatar">
                    <input type="hidden" name="return_to_profile" value="1">
                    <input type="file" name="avatar" id="profile-avatar-upload" class="visually-hidden" accept="image/jpeg,image/png,image/webp" onchange="if(this.files.length) this.form.requestSubmit()">
                    <button type="button" class="btn btn-light rounded-circle shadow-sm" aria-label="{{ __('Photo') }}" title="{{ __('Photo') }}" onclick="document.getElementById('profile-avatar-upload').click()"><i class="bi bi-pencil" aria-hidden="true"></i></button>
                </form>
            @endif
            </div>
            @if($isOwner && $errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
            <div class="flex-grow-1" style="min-width:0">
                <h1 class="section-title mb-0">{{ $profile->full_name }}</h1>
                <p class="text-secondary mb-2">{{ '@'.$profile->username }}</p>
                @if($profile->bio)<p class="mb-2" style="max-width:60ch">{{ $profile->bio }}</p>@endif
                <p class="mb-0 small">
                    <a href="{{ route('profiles.followers', $profile) }}" class="text-body text-decoration-none"><strong>{{ $profile->followers_count }}</strong> {{ __('Followers') }}</a> ·
                    <a href="{{ route('profiles.following', $profile) }}" class="text-body text-decoration-none"><strong>{{ $profile->following_count }}</strong> {{ __('Following') }}</a>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-glass" id="share-profile" data-url="{{ route('profiles.show', $profile) }}"><i class="bi bi-share" aria-hidden="true"></i> {{ __('Share profile') }}</button>
                <span id="share-profile-status" role="status" class="small align-self-center"></span>
                @if($isOwner)
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary"><i class="bi bi-pencil" aria-hidden="true"></i>{{ __('Edit profile') }}</a>
                @elseif($viewer?->isPersonal())
                    <a class="btn btn-glass" href="{{ route('messages.show', $profile) }}"><i class="bi bi-chat-dots"></i> {{ __('Send message') }}</a>
                    @if($isFollowing)
                        <form method="POST" action="{{ route('follows.destroy', $profile) }}">@csrf @method('DELETE')<button class="btn btn-glass">{{ __('Following') }} <i class="bi bi-check2" aria-hidden="true"></i></button></form>
                    @else
                        <form method="POST" action="{{ route('follows.store', $profile) }}">@csrf<button class="btn btn-primary"><i class="bi bi-person-plus" aria-hidden="true"></i>{{ __('Follow') }}</button></form>
                    @endif
                @elseif(! $viewer)
                    <a href="{{ route('login') }}" class="btn btn-primary">{{ __('Log in to follow') }}</a>
                @endif
            </div>
        </div>
        </section>
    </div>

    <div class="container container-wide py-4">
        <nav class="d-flex flex-wrap gap-2 mb-4" aria-label="{{ __('Profile') }}">
            <a class="btn btn-glass" href="#profile-wishes">{{ __('Wishlist') }}</a>
            <a class="btn btn-glass" href="#profile-occasions">{{ __('Upcoming occasions') }}</a>
            @if($isOwner)<a class="btn btn-glass" href="{{ route('orders.index') }}">{{ __('My gifts') }}</a>@endif
        </nav>
        <div class="row g-4">
            <div class="col-lg-8" id="profile-wishes">
                <h2 class="h4 mb-3">{{ $isOwner ? __('Your wishlist') : __(":name's wishlist", ['name' => $profile->first_name]) }}</h2>
                <nav class="d-flex flex-wrap gap-2 mb-3">
                    <a class="btn btn-light" href="{{ route('profiles.show', $profile) }}">{{ __('All wishes') }}</a>
                    @if($defaultVisible)<a class="btn btn-light" href="{{ route('profiles.show', [$profile, 'collection' => 'default']) }}">{{ __('Default list') }}</a>@endif
                    @foreach($visibleCollections as $collection)
                        <a class="btn btn-light" href="{{ route('profiles.show', [$profile, 'collection' => $collection->id]) }}">{{ $collection->name }}</a>
                    @endforeach
                </nav>
                @if(! $canView)
                    <x-empty icon="lock" :title="__('Only followers can see this wishlist')" :text="__('Follow :name to see what they\'re wishing for.', ['name' => $profile->first_name])" />
                @elseif($items->isEmpty())
                    <x-empty icon="heart" :title="__('No wishes yet')" :text="$isOwner ? __('Browse gifts and tap the heart to add them here.') : __(':name has not added any wishes yet.', ['name' => $profile->first_name])">
                        @if($isOwner)<a href="{{ route('products.index') }}" class="btn btn-primary">{{ __('Discover gifts') }}</a>@endif
                    </x-empty>
                @else
                    <div class="row g-3">
                        @foreach($items as $item)
                            <div class="col-sm-6 col-xl-4">@include('pages.user._wish-card', ['item' => $item, 'owner' => $isOwner])</div>
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="col-lg-4" id="profile-occasions">
                <div class="surface p-3 p-lg-4">
                    <h2 class="h5 mb-3"><i class="bi bi-calendar-heart text-cherry" aria-hidden="true"></i> {{ __('Upcoming occasions') }}</h2>
                    @forelse($occasions as $o)
                        <div class="d-flex align-items-center gap-3 py-2 @if(!$loop->last) border-bottom @endif">
                            <div class="text-center rounded-3 bg-blush px-2 py-1" style="min-width:56px">
                                <div class="small fw-bold text-cherry">{{ $o['next']->locale(app()->getLocale())->translatedFormat('M') }}</div>
                                <div class="fs-5 fw-bold lh-1">{{ $o['next']->format('j') }}</div>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ __($o['uo']->occasion->name) }}</div>
                                <div class="small text-secondary">{{ $o['next']->isToday() ? __('Today!') : __('In :days days', ['days' => (int) now()->startOfDay()->diffInDays($o['next'])]) }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">{{ __('No occasions saved yet.') }}</p>
                    @endforelse
                    @if($isOwner)<a href="{{ route('user-occasions.index') }}" class="btn btn-light w-100 mt-3">{{ __('Manage my occasions') }}</a>@endif
                </div>
            </aside>
        </div>
    </div>
    <script>
        document.getElementById('share-profile').addEventListener('click', async function () {
            const url = this.dataset.url;
            try {
                if (navigator.share) { await navigator.share({url}); return; }
                await navigator.clipboard.writeText(url);
                document.getElementById('share-profile-status').textContent = @json(__('Link copied'));
            } catch (error) {
                if (error.name !== 'AbortError') window.prompt(@json(__('Share profile')), url);
            }
        });
    </script>
</x-layouts.app>
