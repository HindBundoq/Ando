<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Notifications\ReviewFlagged;
use App\Notifications\ReviewRejected;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Throwable;

class ReviewService
{
    private const MODERATION_PROMPT = <<<'TXT'
    You moderate product reviews for Wishly, a gifting marketplace.
    Decide only whether the comment is inappropriate to publish.
    Flag: offensive or hateful language, personal abuse or harassment of a person, threats, sexual content, spam, or private personal data such as phone numbers.
    Never flag a review just because it is negative, critical, angry about the product or service, or has a low rating. Honest criticism must be published.
    Reply with exactly one line: either OK, or FLAG: followed by a short reason of at most 12 words.
    TXT;

    public function __construct(private AiService $ai) {}

    // Sender and recipient of a delivered individual gift; recipient only for a group gift.
    public function canReview(User $user, Order $order): bool
    {
        if ($order->status !== 'delivered') {
            return false;
        }

        return $order->recipient_id === $user->id
            || ($order->group_gift_id === null && $order->sender_id === $user->id);
    }

    public function submit(User $user, Order $order, int $rating, ?string $comment): Review
    {
        if (! $this->canReview($user, $order)) {
            throw ValidationException::withMessages(['review' => __('You can review this gift once it has been delivered.')]);
        }

        if (Review::where('order_id', $order->id)->where('user_id', $user->id)->exists()) {
            throw ValidationException::withMessages(['review' => __('You have already reviewed this gift.')]);
        }

        $review = new Review(['rating' => $rating, 'comment' => $comment]);
        $review->forceFill(['order_id' => $order->id, 'user_id' => $user->id, 'product_id' => $order->product_id])->save();

        $this->moderate($review);

        return $review;
    }

    // Only a rejected review can be edited; it goes back through moderation.
    public function resubmit(Review $review, int $rating, ?string $comment): void
    {
        if ($review->moderation_status !== 'rejected') {
            throw ValidationException::withMessages(['review' => __('Only a rejected review can be edited.')]);
        }

        $review->forceFill([
            'rating' => $rating,
            'comment' => $comment,
            'moderation_status' => 'pending',
            'ai_flag_reason' => null,
        ])->save();

        $this->moderate($review);
    }

    public function moderate(Review $review): void
    {
        if (blank($review->comment)) {
            $review->forceFill(['moderation_status' => 'approved'])->save();

            return;
        }

        try {
            $answer = $this->ai->reply(self::MODERATION_PROMPT, [
                ['role' => 'user', 'content' => "Rating: {$review->rating}/5\nComment: {$review->comment}"],
            ], 200);
        } catch (Throwable $e) {
            Log::info('AI moderation unavailable, sending to admin.', ['review' => $review->id]);
            $this->flag($review, 'Automatic check unavailable');

            return;
        }

        if (str_starts_with(strtoupper($answer), 'OK')) {
            $review->forceFill(['moderation_status' => 'approved'])->save();
        } else {
            $reason = trim(preg_replace('/^FLAG:\s*/i', '', $answer)) ?: 'Flagged by automatic check';
            $this->flag($review, mb_substr($reason, 0, 255));
        }
    }

    public function approve(Review $review): void
    {
        $review->forceFill(['moderation_status' => 'approved'])->save();
    }

    public function reject(Review $review): void
    {
        $review->forceFill(['moderation_status' => 'rejected'])->save();
        $review->user->notify(new ReviewRejected($review));
    }

    private function flag(Review $review, string $reason): void
    {
        $review->forceFill(['moderation_status' => 'flagged', 'ai_flag_reason' => $reason])->save();
        Notification::send(User::where('role', 'admin')->get(), new ReviewFlagged($review));
    }
}
