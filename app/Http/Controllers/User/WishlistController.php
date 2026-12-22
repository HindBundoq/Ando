<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\WishlistItem;
use App\Models\WishlistCollection;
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

        $collections = WishlistCollection::where('user_id', $user->id)->orderBy('name')->get();
        $selected = $request->query('collection', 'all');
        abort_unless(is_string($selected) && (in_array($selected, ['all', 'default'], true) || $collections->contains(fn ($c) => (string) $c->id === $selected)), 404);

        return view('pages.user.wishlist', [
            'collections' => $collections,
            'selected' => $selected,
            'items' => $user->wishlistItems()->with(['product.store', 'product.category', 'activeGroupGift'])
                ->when($selected === 'default', fn ($q) => $q->whereNull('wishlist_collection_id'))
                ->when(! in_array($selected, ['all', 'default'], true), fn ($q) => $q->where('wishlist_collection_id', $selected))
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

    public function createCollection(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80']]);
        $collection = new WishlistCollection($data);
        $collection->user_id = $request->user()->id;
        $collection->save();

        return back()->with('success', __('Wishlist saved.'));
    }

    public function renameCollection(Request $request, WishlistCollection $collection): RedirectResponse
    {
        abort_unless($collection->user_id === $request->user()->id, 403);
        $collection->update($request->validate(['name' => ['required', 'string', 'max:80'], 'visibility' => ['sometimes', 'required', 'in:public,followers,private']]));
        return back()->with('success', __('Wishlist saved.'));
    }

    public function deleteCollection(Request $request, WishlistCollection $collection): RedirectResponse
    {
        abort_unless($collection->user_id === $request->user()->id, 403);
        abort_if($collection->visibility !== null && $collection->visibility !== $request->user()->wishlist_visibility && WishlistItem::where('wishlist_collection_id', $collection->id)->exists(), 422, __('Move gifts before deleting a list with different privacy.'));
        $collection->delete(); // Foreign key moves items to the default list.
        return redirect()->route('wishlist.index')->with('success', __('Wishlist saved.'));
    }

    public function updateItem(Request $request, WishlistItem $item): RedirectResponse
    {
        abort_unless($item->user_id === $request->user()->id, 403);
        abort_if($item->isGifted() || $item->activeGroupGift()->exists(), 422);
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'wishlist_collection_id' => ['nullable', 'integer', \Illuminate\Validation\Rule::exists('wishlist_collections', 'id')->where('user_id', $request->user()->id)],
        ]);
        $item->forceFill($data)->save();
        return back()->with('success', __('Wishlist saved.'));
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
