<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\GroupGift;
use App\Models\Product;
use App\Models\UserOccasion;
use App\Models\WishlistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        return redirect()->route(match ($request->user()->role) {
            'admin' => 'admin.dashboard',
            'vendor' => 'vendor.dashboard',
            default => 'feed',
        });
    }

    // Personal home: friends' upcoming occasions, their newest wishes and open group gifts.
    public function index(Request $request): View
    {
        $user = $request->user();
        $friendIds = $user->following()->where('is_active', true)->pluck('users.id');

        $upcoming = UserOccasion::with(['occasion', 'user'])->whereIn('user_id', $friendIds)->get()
            ->map(fn ($uo) => ['uo' => $uo, 'next' => $uo->nextDate()])
            ->filter(fn ($o) => $o['next'] && $o['next']->lte(now()->addDays(60)))
            ->sortBy('next')->take(6)->values();

        $wishes = WishlistItem::active()->whereIn('user_id', $friendIds)
            ->with(['user', 'product.store', 'product.category', 'activeGroupGift'])->latest()->take(8)->get();

        $groupGifts = GroupGift::where('status', 'funding')
            ->whereHas('wishlistItem', fn ($q) => $q->whereIn('user_id', $friendIds))
            ->with(['wishlistItem.product', 'wishlistItem.user'])->latest()->take(4)->get();

        return view('pages.user.home', [
            'upcoming' => $upcoming,
            'wishes' => $wishes,
            'groupGifts' => $groupGifts,
            'suggestions' => Product::available()->with('store')->inRandomOrder()->take(4)->get(),
            'friendCount' => $friendIds->count(),
        ]);
    }
}
