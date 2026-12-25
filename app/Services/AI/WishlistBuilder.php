<?php

namespace App\Services\AI;

use App\Models\User;
use App\Models\WishlistCollection;
use App\Services\WishlistService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WishlistBuilder
{
    public function __construct(private GiftCatalog $catalog, private WishlistService $wishlists) {}

    public function save(User $user, int $messageId, array $data): WishlistCollection
    {
        $message = $user->aiMessages()->where('role', 'assistant')->findOrFail($messageId);
        $ids = array_map('intval', $data['product_ids']);
        if (array_diff($ids, $message->product_ids ?? [])) {
            throw ValidationException::withMessages(['wishlist' => __('Choose gifts from this recommendation only.')]);
        }

        return DB::transaction(function () use ($user, $ids, $data) {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $products = $this->catalog->availableByIds($ids);
            if ($products->count() !== count($ids)) {
                throw ValidationException::withMessages(['wishlist' => __('Some suggested gifts are no longer available.')]);
            }
            $total = $products->sum(fn ($product) => (int) round((float) $product->price * 1000));
            if (isset($data['total_budget']) && $total > (int) round((float) $data['total_budget'] * 1000)) {
                throw ValidationException::withMessages(['wishlist' => __('The selected gifts exceed your total budget.')]);
            }
            $collection = new WishlistCollection(['name' => $data['name'], 'visibility' => $data['visibility']]);
            $collection->user_id = $user->id;
            $collection->save();
            foreach ($products as $product) {
                $item = $this->wishlists->add($user, $product);
                $item->forceFill(['wishlist_collection_id' => $collection->id])->save();
            }

            return $collection;
        });
    }
}
