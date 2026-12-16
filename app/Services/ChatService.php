<?php

namespace App\Services;

use App\Models\AiMessage;
use App\Models\Occasion;
use App\Models\Product;
use App\Models\User;
use App\Support\Money;
use Throwable;

// Gift assistant: one private conversation per user.
class ChatService
{
    private const HISTORY_LIMIT = 20;

    public function __construct(private AiService $ai) {}

    public function send(User $user, string $text): AiMessage
    {
        $user->aiMessages()->create(['role' => 'user', 'content' => $text]);

        $history = $user->aiMessages()->latest('id')->limit(self::HISTORY_LIMIT)->get()->reverse()
            ->map(fn (AiMessage $m) => ['role' => $m->role, 'content' => $m->content])->values()->all();

        try {
            $reply = $this->ai->reply($this->systemPrompt(), $history, 1500);
        } catch (Throwable) {
            $reply = __('Sorry, the gift assistant is unavailable right now. You can still browse gifts by occasion or category.');
        }

        return $user->aiMessages()->create(['role' => 'assistant', 'content' => $reply ?: '…']);
    }

    public function clear(User $user): void
    {
        $user->aiMessages()->delete();
    }

    // Only public catalog data is shared with the AI, never personal details.
    private function systemPrompt(): string
    {
        $products = Product::available()->with(['category', 'store'])->latest()->limit(60)->get()
            ->map(fn (Product $p) => "- {$p->name} | {$p->category->name} | ".Money::format($p->price)." | {$p->store->name}")
            ->implode("\n");

        $occasions = Occasion::active()->pluck('name')->implode(', ');

        $language = app()->getLocale() === 'ar' ? 'Arabic' : 'English';

        return <<<TXT
        You are the toGift gift assistant. toGift is a social gifting platform in Jordan, inspired by the tradition of Nuqout.
        Respond in {$language} unless the user specifically asks for another language.
        Help the user choose a meaningful gift from the catalog below. Ask about the person, the occasion and the budget when unsure.
        Recommend only products from the catalog, with their exact names and prices in JOD. Keep answers short and warm, in plain text without markdown tables.
        You can explain features: wishlists (up to 30 gifts), following people, sending a gift, and Gift Together (friends split one gift within 14 days).
        You cannot place orders, see orders, or access anyone's personal information.

        Occasions: {$occasions}

        Catalog:
        {$products}
        TXT;
    }
}
