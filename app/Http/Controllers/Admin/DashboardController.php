<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Store;
use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, StatsService $stats): View
    {
        $range = $stats->range($request->string('range')->toString());

        return view('pages.admin.dashboard', [
            'range' => $range,
            'stats' => $stats->forAdmin($range),
            'pendingStores' => Store::where('status', 'pending')->with('owner')->latest()->take(5)->get(),
            'flaggedReviews' => Review::where('moderation_status', 'flagged')->count(),
        ]);
    }
}
