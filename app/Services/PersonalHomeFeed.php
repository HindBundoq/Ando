<?php

namespace App\Services;

use App\Models\GroupGift;
use App\Models\Product;
use App\Models\User;
use App\Models\UserOccasion;
use App\Models\WishlistItem;

class PersonalHomeFeed
{
    public function for(User $user): array
    {
        $friendIds = $user->following()->where('is_active', true)->pluck('users.id');

        $upcoming = UserOccasion::with(['occasion', 'user'])->whereIn('user_id', $friendIds)->whereIn('visibility', ['public', 'followers'])->get()
            ->map(fn ($uo) => ['uo' => $uo, 'next' => $uo->nextDate()])
            ->filter(fn ($o) => $o['next'] && $o['next']->lte(now()->addDays(60)))
            ->sortBy('next')->take(6)->values();

        $wishes = WishlistItem::active()->whereIn('user_id', $friendIds)
            ->where(fn ($q) => $q->whereNull('wishlist_collection_id')->orWhereHas('collection', fn ($c) => $c->whereNull('visibility')->orWhereIn('visibility', ['public', 'followers'])))
            ->with(['user', 'product.store', 'product.category', 'activeGroupGift'])->latest()->take(8)->get();

        $groupGifts = GroupGift::where('status', 'funding')
            ->whereHas('wishlistItem', fn ($q) => $q->whereIn('user_id', $friendIds)->where(fn ($w) => $w->whereNull('wishlist_collection_id')->orWhereHas('collection', fn ($c) => $c->whereNull('visibility')->orWhereIn('visibility', ['public', 'followers']))))
            ->with(['wishlistItem.product', 'wishlistItem.user'])->latest()->take(4)->get();

        return [
            'upcoming' => $upcoming,
            'wishes' => $wishes,
            'groupGifts' => $groupGifts,
            'suggestions' => Product::available()->with('store')->inRandomOrder()->take(4)->get(),
            'friendCount' => $friendIds->count(),
        ];
    }
}
