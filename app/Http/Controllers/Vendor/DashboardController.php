<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, StatsService $stats): View
    {
        $store = $request->user()->store;
        $range = $stats->range($request->string('range')->toString());

        return view('pages.vendor.dashboard', [
            'store' => $store,
            'range' => $range,
            'stats' => $store->isApproved() ? $stats->forStore($store, $range) : null,
        ]);
    }
}
