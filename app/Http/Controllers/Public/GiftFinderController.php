<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\GiftFinderRequest;
use App\Models\Category;
use App\Models\Occasion;
use App\Services\GiftFinderService;
use Illuminate\View\View;

class GiftFinderController extends Controller
{
    public function __invoke(GiftFinderRequest $request, GiftFinderService $finder): View
    {
        $filters = $request->validated();
        $products = isset($filters['find']) ? $finder->search($filters) : null;
        $wishedIds = $products && $request->user()?->isPersonal()
            ? $request->user()->wishlistItems()->active()->whereIn('product_id', $products->pluck('id'))->pluck('product_id')->all()
            : [];

        return view('pages.public.gift-finder', [
            'filters' => $filters, 'products' => $products, 'wishedIds' => $wishedIds,
            'categories' => Category::active()->orderBy('name')->get(),
            'occasions' => Occasion::active()->orderBy('name')->get(),
        ]);
    }
}
