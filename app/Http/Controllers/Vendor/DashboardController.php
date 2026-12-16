<?php
namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, StatsService $stats): View
    {
        $store = $request->user()->store;
        abort_unless($store, 403);
        $range = $stats->range($request->string('range')->toString());
        $statistics = null;
        $recentOrders = collect();
        $lowStock = 0;

        if ($store->isApproved()) {
            $statistics = $stats->forStore($store, $range);
            $recentOrders = Order::whereHas('product', function ($query) use ($store) {
                $query->where('store_id', $store->id);
            })->whereIn('status', ['paid', 'preparing', 'ready', 'out_for_delivery', 'delivered'])
                ->whereNotNull('paid_at')->with('product:id,name')->latest('paid_at')->limit(5)
                ->get(['id', 'product_id', 'product_price', 'status', 'paid_at']);
            $lowStock = $store->products()->where('status', 'active')->where('stock', '<=', 5)->count();
        }

        return view('pages.vendor.dashboard', [
            'store' => $store, 'range' => $range, 'stats' => $statistics,
            'recentOrders' => $recentOrders, 'lowStock' => $lowStock,
        ]);
    }
}
