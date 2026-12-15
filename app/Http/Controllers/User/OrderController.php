<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ReviewService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $with = ['product.store', 'recipient', 'sender', 'groupGift'];
        $visible = fn ($q) => $q->whereNotIn('status', ['pending_payment', 'cancelled']);

        return view('pages.user.orders', [
            'sent' => Order::where('sender_id', $user->id)->where($visible)->with($with)->latest()->get(),
            'contributed' => Order::whereHas('groupGift.contributions', fn ($q) => $q->where('user_id', $user->id)->where('status', 'paid'))
                ->with($with)->latest()->get(),
            'received' => $user->receivedOrders()->where($visible)->with($with)->latest()->get(),
        ]);
    }

    public function show(Request $request, Order $order, ReviewService $reviews): View
    {
        $user = $request->user();
        $isContributor = $order->group_gift_id
            && $order->groupGift->contributions()->where('user_id', $user->id)->where('status', 'paid')->exists();

        abort_unless($order->sender_id === $user->id || $order->recipient_id === $user->id || $isContributor, 403);

        $order->load(['product.store', 'recipient', 'sender', 'groupGift']);

        return view('pages.user.order', [
            'order' => $order,
            'canReview' => $reviews->canReview($user, $order),
            'review' => $order->reviews()->where('user_id', $user->id)->first(),
        ]);
    }
}
