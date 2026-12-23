<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SmartRecommendations
{
    public function for(User $user): Collection
    {
        $saved = $user->wishlistItems()->active()->select('product_id');
        $categories = Product::available()->whereIn('id', clone $saved)->select('category_id');

        return Product::available()->with(['store', 'category'])
            ->whereIn('category_id', $categories)
            ->whereNotIn('id', $saved)
            ->withAvg('approvedReviews as recommendation_rating', 'rating')
            ->orderByDesc('recommendation_rating')->latest()->orderBy('id')
            ->limit(4)->get();
    }
}
