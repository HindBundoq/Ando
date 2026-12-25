<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\GiftComparisonRequest;
use App\Models\Product;
use Illuminate\View\View;

class GiftComparisonController extends Controller
{
    public function __invoke(GiftComparisonRequest $request): View
    {
        $filters = $request->validated();
        $ids = $filters['products'] ?? [];
        $products = Product::available()->with(['store', 'category'])
            ->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews')
            ->whereIn('id', $ids)->orderBy('price')->orderBy('id')->get();
        $candidates = Product::available()->with('store')
            ->whereNotIn('id', $products->modelKeys())
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where('name', 'like', '%'.$term.'%'))
            ->orderBy('name')->orderBy('id')->paginate(20)->withQueryString();

        return view('pages.public.gift-comparison', [
            'products' => $products, 'candidates' => $candidates,
            'filters' => $filters, 'missing' => count($ids) - $products->count(),
        ]);
    }
}
