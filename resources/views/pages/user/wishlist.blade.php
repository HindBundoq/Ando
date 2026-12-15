<x-layouts.app title="My wishlist">
    @php($user = auth()->user())
    <div class="container container-wide py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h1 class="section-title mb-1">My wishlist</h1>
                <p class="lead-muted mb-0">{{ $activeCount }} of {{ $limit }} wishes</p>
            </div>
            <form method="POST" action="{{ route('wishlist.visibility') }}" class="surface p-2 d-flex align-items-center gap-2">
                @csrf @method('PATCH')
                <label for="wishlist_visibility" class="small fw-semibold ps-2">Who can see it</label>
                <select id="wishlist_visibility" name="wishlist_visibility" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="public" @selected($user->wishlist_visibility === 'public')>Anyone with the link</option>
                    <option value="followers" @selected($user->wishlist_visibility === 'followers')>Followers only</option>
                </select>
                <noscript><button class="btn btn-sm btn-primary">Save</button></noscript>
            </form>
        </div>
        <div class="progress-gift mb-4" role="progressbar" aria-label="Wishlist capacity" aria-valuenow="{{ $activeCount }}" aria-valuemin="0" aria-valuemax="{{ $limit }}"><span style="width:{{ min(100, $activeCount / max(1, $limit) * 100) }}%"></span></div>
        @if($items->isEmpty())
            <x-empty icon="heart" title="Your wishlist is empty" text="Browse gifts and tap the heart on anything you'd love to receive.">
                <a href="{{ route('products.index') }}" class="btn btn-primary">Discover gifts</a>
            </x-empty>
        @else
            <div class="row g-3">
                @foreach($items as $item)
                    <div class="col-6 col-md-4 col-xl-3">@include('pages.user._wish-card', ['item' => $item, 'owner' => true])</div>
                @endforeach
            </div>
        @endif
        <p class="small text-secondary mt-4 mb-0"><i class="bi bi-info-circle" aria-hidden="true"></i> Share your profile so friends can find it: <a href="{{ route('profiles.show', $user) }}">{{ route('profiles.show', $user) }}</a></p>
    </div>
</x-layouts.app>
