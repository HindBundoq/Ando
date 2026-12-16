<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(private ReviewService $reviews) {}

    public function store(Request $request, Order $order): RedirectResponse
    {
        $data = $this->validated($request);

        $review = $this->reviews->submit($request->user(), $order, $data['rating'], $data['comment'] ?? null);

        return back()->with('success', $this->message($review));
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);

        $data = $this->validated($request);
        $this->reviews->resubmit($review, $data['rating'], $data['comment'] ?? null);

        return back()->with('success', $this->message($review->fresh()));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function message(Review $review): string
    {
        return $review->moderation_status === 'approved'
            ? __('Thanks! Your review is published.')
            : __('Thanks! Your review will appear after a quick check by our team.');
    }
}
