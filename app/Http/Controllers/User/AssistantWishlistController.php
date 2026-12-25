<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AI\WishlistBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssistantWishlistController extends Controller
{
    public function store(Request $request, int $message, WishlistBuilder $builder): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'visibility' => ['required', 'in:private,followers,public'],
            'product_ids' => ['required', 'array', 'min:1', 'max:6'],
            'product_ids.*' => ['required', 'integer', 'distinct', 'min:1'],
            'total_budget' => ['nullable', 'numeric', 'min:0', 'max:100000', 'decimal:0,3'],
        ]);
        $collection = $builder->save($request->user(), $message, $data);

        return redirect()->route('wishlist.index', ['collection' => $collection->id])->with('success', __('Wishlist saved.'));
    }
}
