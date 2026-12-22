<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\GroupGift;
use App\Models\Payment;
use App\Models\WishlistItem;
use App\Services\GroupGiftService;
use App\Services\PaymentService;
use App\Services\WishlistService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class GroupGiftController extends Controller
{
    public function __construct(private GroupGiftService $groupGifts) {}

    public function show(Request $request, GroupGift $groupGift, WishlistService $wishlists): View
    {
        $groupGift->load(['wishlistItem.product.store', 'wishlistItem.user', 'creator']);
        $recipient = $groupGift->wishlistItem->user;

        abort_unless($wishlists->canViewItem($groupGift->wishlistItem, $request->user()), 403, __('This wishlist is visible to followers only.'));

        $contributors = $groupGift->contributions()->where('status', 'paid')->with('user')->latest('paid_at')->get();

        return view('pages.user.group-gift', [
            'groupGift' => $groupGift,
            'recipient' => $recipient,
            'product' => $groupGift->wishlistItem->product,
            'contributors' => $contributors,
            'collected' => Money::fromFils($groupGift->collectedFils()),
            'remaining' => Money::fromFils($groupGift->remainingFils()),
            'held' => Money::fromFils($groupGift->heldFils()),
            'target' => Money::fromFils($groupGift->targetFils()),
            'minContribution' => config('wishly.group_gift.min_contribution'),
        ]);
    }

    public function store(Request $request, WishlistItem $item, WishlistService $wishlists): RedirectResponse
    {
        abort_unless($wishlists->canViewItem($item, $request->user()), 403);

        $groupGift = $this->groupGifts->start($request->user(), $item);

        return redirect()->route('group-gifts.show', $groupGift)->with('success', __('Gift Together is open. Share the link with friends.'));
    }

    public function contribute(Request $request, GroupGift $groupGift): RedirectResponse
    {
        abort_unless(app(WishlistService::class)->canViewItem($groupGift->wishlistItem, $request->user()), 403);
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:0.01', 'max:99999']]);

        try {
            $payment = $this->groupGifts->startContribution($request->user(), $groupGift, (string) $data['amount']);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', __('Payment could not start. Check the Stripe test keys and try again.'));
        }

        return redirect()->away($payment->checkout_url);
    }

    public function destroy(Request $request, GroupGift $groupGift, PaymentService $payments): RedirectResponse
    {
        abort_unless($groupGift->creator_id === $request->user()->id, 403);

        $this->groupGifts->cancel($groupGift, 'creator', $payments);

        return redirect()->route('profiles.show', $groupGift->wishlistItem->user)->with('success', __('Group gift cancelled.'));
    }

    public function success(Request $request, Payment $payment, PaymentService $payments): View|RedirectResponse
    {
        abort_unless($payment->user_id === $request->user()->id && $payment->type === 'contribution', 403);

        if ($payment->status === 'pending') {
            rescue(fn () => $payments->syncFromStripe($payment), report: false);
        }

        $payment->refresh()->load('groupGift.wishlistItem.product', 'groupGift.wishlistItem.user');

        return view('pages.user.contributed', ['payment' => $payment, 'groupGift' => $payment->groupGift]);
    }
}
