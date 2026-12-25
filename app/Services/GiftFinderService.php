<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GiftFinderService
{
    public function search(array $filters): LengthAwarePaginator
    {
        return Product::available()->with(['store', 'category'])
            ->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews')
            ->when($filters['occasion'] ?? null, fn ($query, $slug) => $query->whereHas('occasions', fn ($occasion) => $occasion->where('slug', $slug)->where('is_active', true)))
            ->when($filters['category'] ?? null, fn ($query, $slug) => $query->whereHas('category', fn ($category) => $category->where('slug', $slug)))
            ->when(isset($filters['max']), fn ($query) => $query->where('price', '<=', $filters['max']))
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(fn ($match) => $match->where('name', 'like', '%'.$term.'%')->orWhere('description', 'like', '%'.$term.'%')))
            ->orderByDesc('rating')->orderBy('price')->orderBy('id')->paginate(9)->appends($filters);
    }
}
