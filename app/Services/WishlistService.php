<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WishlistService
{
    public function add(User $user, Product $product): WishlistItem
    {
        if (! $product->isAvailable()) {
            throw ValidationException::withMessages(['product' => __('This gift is not available right now.')]);
        }

        return DB::transaction(function () use ($user, $product) {
            // Lock the user row so two quick clicks cannot pass the checks together.
            User::whereKey($user->id)->lockForUpdate()->first();

            $active = $user->wishlistItems()->active();

            if ((clone $active)->where('product_id', $product->id)->exists()) {
                throw ValidationException::withMessages(['product' => __('This gift is already on your wishlist.')]);
            }

            if ($active->count() >= config('wishly.wishlist_limit')) {
                throw ValidationException::withMessages([
                    'product' => __('Your wishlist is full (:limit gifts). Remove one first.', ['limit' => config('wishly.wishlist_limit')]),
                ]);
            }

            return $user->wishlistItems()->create(['product_id' => $product->id]);
        });
    }

    public function remove(WishlistItem $item): void
    {
        if ($item->activeGroupGift()->exists()) {
            throw ValidationException::withMessages(['item' => __('A group gift is collecting for this item, so it cannot be removed.')]);
        }

        $item->delete();
    }

    public function canViewCollection(User $owner, ?User $viewer, ?\App\Models\WishlistCollection $collection): bool
    {
        if ($viewer?->id === $owner->id) return true;
        if (! $owner->is_active || ! $owner->isPersonal()) return false;
        $visibility = $collection?->visibility ?? $owner->wishlist_visibility;
        return $visibility === 'public' || ($visibility === 'followers' && $owner->isFollowedBy($viewer));
    }

    public function canViewItem(WishlistItem $item, ?User $viewer): bool
    {
        return $this->canViewCollection($item->user, $viewer, $item->collection);
    }

    // Owner always sees it; public lists are open; followers-only lists need a follower.
    public function canView(User $owner, ?User $viewer): bool
    {
        if ($viewer?->id === $owner->id || $viewer?->isAdmin()) {
            return true;
        }

        if (! $owner->is_active || ! $owner->isPersonal()) {
            return false;
        }

        return $owner->wishlist_visibility === 'public' || $owner->isFollowedBy($viewer);
    }
}
