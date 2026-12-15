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
        $canView = $wishlists->canView($user, $viewer);

        $items = $canView
            ? $user->wishlistItems()->whereNull('deleted_at')
                ->where(fn ($q) => $q->whereNull('gifted_at')->orWhere('gifted_at', '>', now()->subDays(30)))
                ->with(['product.store', 'product.category', 'activeGroupGift'])->latest()->get()
            : collect();

        return view('pages.public.profile', [
            'profile' => $user->loadCount(['followers', 'following']),
            'canView' => $canView,
            'items' => $items,
            'occasions' => $user->userOccasions()->with('occasion')->get()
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
