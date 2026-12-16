<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Occasion;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:80'],
            'occasion' => ['nullable', 'string', 'max:80'],
            'store' => ['nullable', 'string', 'max:120'],
            'min' => ['nullable', 'numeric', 'min:0'],
            'max' => ['nullable', 'numeric', 'min:0', ...($request->filled('min') ? ['gte:min'] : [])],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc'],
        ]);

        $products = Product::available()->with(['store', 'category'])
            ->withAvg('approvedReviews as rating', 'rating')
            ->withCount('approvedReviews')
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhereHas('store', fn ($store) => $store->where('name', 'like', "%{$term}%"))))
            ->when($filters['category'] ?? null, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($filters['occasion'] ?? null, fn ($q, $slug) => $q->whereHas('occasions', fn ($o) => $o->where('slug', $slug)))
            ->when($filters['store'] ?? null, fn ($q, $slug) => $q->whereHas('store', fn ($s) => $s->where('slug', $slug)))
            ->when(isset($filters['min']), fn ($q) => $q->where('price', '>=', $filters['min']))
            ->when(isset($filters['max']), fn ($q) => $q->where('price', '<=', $filters['max']))
            ->when(($filters['sort'] ?? 'newest') === 'price_asc', fn ($q) => $q->orderBy('price'))
            ->when(($filters['sort'] ?? 'newest') === 'price_desc', fn ($q) => $q->orderByDesc('price'))
            ->latest()
            ->orderByDesc('id')
            ->paginate(9)->withQueryString();

        $wishedIds = $request->user()?->isPersonal()
            ? $request->user()->wishlistItems()->active()->whereIn('product_id', $products->pluck('id'))->pluck('product_id')->all()
            : [];

        return view('pages.public.products.index', [
            'wishedIds' => $wishedIds,
            'products' => $products,
            'filters' => $filters,
            'categories' => Category::active()->orderBy('name')->get(),
            'occasions' => Occasion::active()->orderBy('name')->get(),
            'stores' => Store::selling()->orderBy('name')->get(),
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        $product->load(['store', 'category', 'occasions']);
        abort_unless($product->status === 'active' && $product->store->isApproved(), 404);

        $reviews = $product->approvedReviews()->with('user')->latest()->get();

        $related = Product::available()->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)->with(['store', 'category'])
            ->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews')->take(4)->get();
        $wishedIds = $request->user()?->isPersonal()
            ? $request->user()->wishlistItems()->active()->whereIn('product_id', $related->pluck('id'))->pluck('product_id')->all()
            : [];

        return view('pages.public.products.show', [
            'wishedIds' => $wishedIds,
            'product' => $product,
            'reviews' => $reviews,
            'rating' => $reviews->avg('rating'),
            'related' => $related,
            'onWishlist' => $request->user()?->wishlistItems()->active()->where('product_id', $product->id)->exists() ?? false,
        ]);
    }
}
