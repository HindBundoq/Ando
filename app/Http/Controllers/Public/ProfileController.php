<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, User $user, WishlistService $wishlists): View
    {
        abort_unless($user->isPersonal() && $user->is_active, 404);

        $viewer = $request->user();
        $collections = \App\Models\WishlistCollection::where('user_id', $user->id)->get()
            ->filter(fn ($c) => $wishlists->canViewCollection($user, $viewer, $c));
        $defaultVisible = $wishlists->canViewCollection($user, $viewer, null);
        $selected = $request->query('collection', 'all');
        abort_unless(is_string($selected) && ($selected === 'all' || ($selected === 'default' && $defaultVisible) || $collections->contains(fn ($c) => (string) $c->id === $selected)), 404);
        $canView = $defaultVisible || $collections->isNotEmpty();

        $items = $canView
            ? $user->wishlistItems()->whereNull('deleted_at')
                ->where(function ($q) use ($collections, $defaultVisible) {
                    $q->whereIn('wishlist_collection_id', $collections->pluck('id'));
                    if ($defaultVisible) $q->orWhereNull('wishlist_collection_id');
                })
                ->when($selected === 'default', fn ($q) => $q->whereNull('wishlist_collection_id'))
                ->when(! in_array($selected, ['all', 'default'], true), fn ($q) => $q->where('wishlist_collection_id', $selected))
                ->where(fn ($q) => $q->whereNull('gifted_at')->orWhere('gifted_at', '>', now()->subDays(30)))
                ->with(['product.store', 'product.category', 'activeGroupGift'])->latest()->get()
            : collect();

        return view('pages.public.profile', [
            'profile' => $user->loadCount(['followers', 'following']),
            'canView' => $canView,
            'visibleCollections' => $collections,
            'defaultVisible' => $defaultVisible,
            'items' => $items,
            'occasions' =>  $user->userOccasions()->with('occasion')
                ->when($viewer?->id !== $user->id, fn ($q) => $q->whereIn('visibility', $user->isFollowedBy($viewer) ? ['public', 'followers'] : ['public']))->get()
                ->map(fn ($uo) => ['uo' => $uo, 'next' => $uo->nextDate()])
                ->filter(fn ($o) => $o['next'] !== null)->sortBy('next')->values(),
            'isFollowing' => $user->isFollowedBy($viewer),
            'isOwner' => $viewer?->id === $user->id,
        ]);
    }

    public function followers(User $user): View
    {
        return $this->people($user, 'Followers', $user->followers());
    }

    public function following(User $user): View
    {
        return $this->people($user, 'Following', $user->following());
    }

    private function people(User $user, string $title, $relation): View
    {
        abort_unless($user->isPersonal() && $user->is_active, 404);

        return view('pages.public.people', [
            'profile' => $user,
            'title' => $title,
            'people' => $relation->where('is_active', true)->orderBy('first_name')->paginate(24),
        ]);
    }
}
