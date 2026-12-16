<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\WishlistItem;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(private WishlistService $wishlists) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('pages.user.wishlist', [
            'items' => $user->wishlistItems()->with(['product.store', 'product.category', 'activeGroupGift'])
                ->orderByRaw('gifted_at IS NOT NULL')->latest()->get(),
            'activeCount' => $user->wishlistItems()->active()->count(),
            'limit' => config('wishly.wishlist_limit'),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $this->wishlists->add($request->user(), $product);

        return back()->with('success', __(':product is on your wishlist.', ['product' => __($product->name)]));
    }

    public function destroy(Request $request, WishlistItem $item): RedirectResponse
    {
        abort_unless($item->user_id === $request->user()->id, 403);

        $this->wishlists->remove($item);

        return back()->with('success', __('Removed from your wishlist.'));
    }

    public function visibility(Request $request): RedirectResponse
    {
        $data = $request->validate(['wishlist_visibility' => ['required', 'in:public,followers']]);
        $request->user()->update($data);

        return back()->with('success', $data['wishlist_visibility'] === 'public'
            ? __('Anyone with the link can see your wishlist.')
            : __('Only your followers can see your wishlist now.'));
    }
}
