<?php

namespace App\Services\AI;

use App\Models\User;

class PersonalAssistantContext
{
    public function describe(User $user): array
    {
        $today = now()->startOfDay();
        $until = $today->copy()->addDays(90);
        $occasions = $user->userOccasions()->with('occasion')
            ->whereHas('occasion', fn ($query) => $query->active())->get()
            ->map(function ($entry) use ($today) {
                $date = $entry->nextDate($today);

                return $date ? ['name' => $entry->occasion->name, 'date' => $date->toDateString()] : null;
            })->filter()->filter(fn ($entry) => $entry['date'] >= $today->toDateString() && $entry['date'] <= $until->toDateString())
            ->sortBy('date')->take(10)->values()->all();

        $wishlist = $user->wishlistItems()->active()->whereHas('product', fn ($query) => $query->available())
            ->with('product.category')->latest('id')->limit(20)->get()
            ->map(fn ($item) => $item->product?->category?->name)->filter()->unique()->values()->all();

        return ['today' => $today->toDateString(), 'upcoming_occasions' => $occasions, 'wishlist_categories' => $wishlist];
    }
}
