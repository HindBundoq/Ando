<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\GiftService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// toGift coordinates delivery, so admins move orders out for delivery and mark them delivered.
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        return view('pages.admin.orders.index', [
            'orders' => Order::with(['product.store', 'recipient', 'sender'])
                ->where('status', '!=', 'pending_payment')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Order $order): View
    {
        return view('pages.admin.orders.show', [
            'order' => $order->load(['product.store', 'recipient', 'sender', 'groupGift', 'payments.user']),
        ]);
    }

    public function status(Request $request, Order $order, GiftService $gifts): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Order::ADMIN_STATUSES)]]);

        $allowed = ['ready' => 'out_for_delivery', 'out_for_delivery' => 'delivered'];
        if (($allowed[$order->status] ?? null) !== $data['status']) {
            return back()->with('error', 'The store must mark the gift ready before it can go out for delivery.');
        }

        $gifts->updateStatus($order, $data['status']);

        return back()->with('success', "Order {$order->number()} updated.");
    }

    public function cancel(Order $order, GiftService $gifts, PaymentService $payments): RedirectResponse
    {
        $gifts->cancel($order, $payments);

        return back()->with('success', "Order {$order->number()} was cancelled and refunded.");
    }
}
