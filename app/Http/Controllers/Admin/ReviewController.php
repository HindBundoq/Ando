<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Admins approve or reject; they never edit what a user wrote.
class ReviewController extends Controller
{
    public function __construct(private ReviewService $reviews) {}

    public function index(Request $request): View
    {
        $status = $request->string('status', 'flagged')->toString();

        return view('pages.admin.reviews', [
            'reviews' => Review::with(['user', 'product'])
                ->when(in_array($status, ['pending', 'approved', 'flagged', 'rejected'], true), fn ($q) => $q->where('moderation_status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'status' => $status,
            'counts' => Review::selectRaw('moderation_status, count(*) as total')->groupBy('moderation_status')->pluck('total', 'moderation_status'),
        ]);
    }

    public function approve(Review $review): RedirectResponse
    {
        $this->reviews->approve($review);

        return back()->with('success', 'Review published.');
    }

    public function reject(Review $review): RedirectResponse
    {
        $this->reviews->reject($review);

        return back()->with('success', 'Review rejected. The author was notified.');
    }
}
