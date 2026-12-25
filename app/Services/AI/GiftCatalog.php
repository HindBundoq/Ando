<?php

namespace App\Services\AI;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class GiftCatalog
{
    private const CANDIDATE_LIMIT = 80;

    public function candidates(?string $budget): Collection
    {
        return Product::available()
            ->with(['category', 'store', 'occasions'])
            ->when($budget !== null, fn ($query) => $query->where('price', '<=', $budget))
            ->latest('id')
            ->limit(self::CANDIDATE_LIMIT)
            ->get();
    }

    public function describe(Collection $products): array
    {
        return $products->map(fn (Product $product) => [
            'id' => $product->id,
            'name' => $product->name,
            'category' => $product->category->name,
            'description' => mb_substr(strip_tags($product->description ?? ''), 0, 240),
            'price_jod' => $product->price,
            'occasions' => $product->occasions->where('is_active', true)->pluck('name')->values()->all(),
        ])->all();
    }

    public function availableByIds(array $ids, ?string $budget = null): Collection
    {
        return Product::available()->with(['category', 'store'])
            ->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews')
            ->whereIn('id', $ids)
            ->when($budget !== null, fn ($query) => $query->where('price', '<=', $budget))
            ->get()->keyBy('id');
    }
}
