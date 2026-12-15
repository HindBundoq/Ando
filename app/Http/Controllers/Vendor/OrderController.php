<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\GiftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Vendors see the product, order number, gift message and the recipient's first name only.
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $orders = Order::whereHas('product', fn ($q) => $q->where('store_id', $request->user()->store->id))
            ->whereNotIn('status', ['pending_payment', 'cancelled'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->with(['product', 'recipient:id,first_name'])->latest('paid_at')->paginate(20)->withQueryString();

        return view('pages.vendor.orders', ['orders' => $orders, 'status' => $status]);
    }

    public function update(Request $request, Order $order, GiftService $gifts): RedirectResponse
    {
        abort_unless($order->product->store_id === $request->user()->store->id, 403);

        $data = $request->validate(['status' => ['required', Rule::in(Order::VENDOR_STATUSES)]]);

        $allowed = ['paid' => 'preparing', 'preparing' => 'ready'];
        if (($allowed[$order->status] ?? null) !== $data['status']) {
            return back()->with('error', 'That status change is not allowed for this order.');
        }

        $gifts->updateStatus($order, $data['status']);

        return back()->with('success', "Order {$order->number()} is now ".str_replace('_', ' ', $data['status']).'.');
    }
}
