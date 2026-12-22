<?php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\WishlistItem;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class ReservationController extends Controller
{
    public function store(Request $request, WishlistItem $item, WishlistService $wishlists)
    {
        DB::transaction(function () use ($request, $item, $wishlists) {
            $item = WishlistItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
            $viewer = $request->user();
            abort_unless($viewer->is_active && $viewer->id !== $item->user_id && $wishlists->canViewItem($item, $viewer), 403);
            if ($item->isGifted() || $item->activeGroupGift()->exists() || ! $item->product->isAvailable() || $item->reservedForOther($viewer->id)) {
                throw ValidationException::withMessages(['gift' => __('This gift cannot be reserved right now.')]);
            }
            if (! $item->hasReservation()) {
                $item->forceFill(['reserved_by' => $viewer->id, 'reserved_until' => now()->addHours(48)])->save();
            }
        });
        return back()->with('success', __('Gift reserved for 48 hours.'));
    }
    public function destroy(Request $request, WishlistItem $item)
    {
        DB::transaction(function () use ($request, $item) {
            $item = WishlistItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $item->reserved_by === $request->user()->id, 403);
            $item->forceFill(['reserved_by' => null, 'reserved_until' => null])->save();
        });
        return back()->with('success', __('Reservation cancelled.'));
    }
}
