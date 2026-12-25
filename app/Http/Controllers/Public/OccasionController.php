<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Occasion;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OccasionController extends Controller
{
    public function index(Request $request): View
    {
        $seasons = config('occasions.featured');
        $occasions = Occasion::active()->withCount(['products' => fn ($q) => $q->available()])->get();
        $public = $occasions->where('is_personal', false)
            ->whereNotIn('slug', ['christmas-eve', 'fathers-day', 'womens-day', 'labour-day'])
            ->sortBy('name')
            ->sortBy(function (Occasion $occasion) use ($seasons) {
                $priority = array_search($occasion->slug, $seasons, true);

                return $priority === false ? count($seasons) : $priority;
            })
            ->values();

        // Highlight the closest upcoming dated occasion. Keep undated ones browsable.
        $highlight = $public->filter(fn (Occasion $occasion) => $occasion->nextDate() !== null)
            ->sortBy(fn (Occasion $occasion) => $occasion->nextDate()->timestamp)
            ->first() ?? $public->first();

        $filter = $request->validate(['season' => ['nullable', 'string', 'max:80']]);
        $selected = $public->firstWhere('slug', $filter['season'] ?? null) ?? $highlight;
        $gifts = collect();
        $stores = collect();
        $latest = collect();

        if ($selected) {
            $gifts = $selected->products()->available()->with(['store', 'category'])
                ->latest('products.created_at')->take(4)->get();

            $matchingProducts = fn ($query) => $query->available()
                ->whereHas('occasions', fn ($occasion) => $occasion->whereKey($selected->id));

            $stores = Store::selling()->whereHas('products', $matchingProducts)
                ->withCount(['products' => $matchingProducts])
                ->orderByDesc('products_count')->take(4)->get();
        }

        // Never present unrelated gifts as gifts for the selected occasion.
        if ($gifts->isEmpty()) {
            $latest = Product::available()->with(['store', 'category'])->latest()->take(4)->get();
        }

        return view('pages.public.occasions', [
            'public' => $public,
            'personal' => $occasions->where('is_personal', true),
            'highlight' => $highlight,
            'selected' => $selected,
            'gifts' => $gifts,
            'stores' => $stores,
            'latest' => $latest,
            'daysUntil' => $highlight?->nextDate()
                ? (int) now()->startOfDay()->diffInDays($highlight->nextDate())
                : null,
        ]);
    }
}
