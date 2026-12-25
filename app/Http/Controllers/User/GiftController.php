<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\WishlistItem;
use App\Services\GiftService;
use App\Services\PaymentService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class GiftController extends Controller
{
    public function create(Request $request, Product $product): View
    {
        $user = $request->user();
        $item = $request->filled('item') ? WishlistItem::with('user')->find($request->integer('item')) : null;
        abort_if($request->filled('item') && (! $item || ! app(\App\Services\WishlistService::class)->canViewItem($item, $user)), 404);
        $recipient = $item?->user ?? ($request->filled('to') ? User::where('username', $request->string('to'))->first() : null);

        return view('pages.user.gift-checkout', [
            'product' => $product->load('store'),
            'item' => $item,
            'recipient' => $recipient,
            'friends' => $user->following()->where('role', 'user')->where('is_active', true)->orderBy('first_name')->get(),
            'deliveryFee' => config('wishly.delivery_fee'),
            'total' => Money::fromFils(Money::toFils($product->price) + Money::toFils(config('wishly.delivery_fee'))),
        ]);
    }

    public function store(Request $request, Product $product, GiftService $gifts): RedirectResponse
    {
        $data = $request->validate([
            'recipient' => ['required', 'exists:users,username'],
            'item' => ['nullable', 'integer'],
            'gift_message' => ['nullable', 'string', 'max:500'],
        ]);

        $recipient = User::where('username', $data['recipient'])->firstOrFail();
        $item = isset($data['item']) ? WishlistItem::find($data['item']) : null;

        abort_if(isset($data['item']) && (! $item || ! app(\App\Services\WishlistService::class)->canViewItem($item, $request->user())), 404);
        try {
            $payment = $gifts->startCheckout($request->user(), $recipient, $product, $item, $data['gift_message'] ?? null);
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', __('Payment could not start. Check the Stripe test keys and try again.'));
        }

        return redirect()->away($payment->checkout_url);
    }

    public function success(Request $request, Payment $payment, PaymentService $payments): View
    {
        abort_unless($payment->user_id === $request->user()->id && $payment->type === 'gift', 403);

        // The webhook may be slower than the redirect, so ask Stripe directly.
        if ($payment->status === 'pending') {
            rescue(fn () => $payments->syncFromStripe($payment), report: false);
        }

        $payment->refresh()->load('order.product', 'order.recipient');

        return view('pages.user.gift-sent', ['payment' => $payment, 'order' => $payment->order]);
    }
}
