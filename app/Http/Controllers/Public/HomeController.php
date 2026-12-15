<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GroupGift;
use App\Models\Occasion;
use App\Models\Product;
use App\Models\Store;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Shopping includes every active occasion, even when its date is not confirmed.
        $occasions = Occasion::active()->get();
        $publicOccasions = $occasions->where('is_personal', false)
            ->sortBy(fn (Occasion $occasion) => $occasion->nextDate()?->timestamp ?? PHP_INT_MAX)
            ->values();
        $personalOccasions = $occasions->where('is_personal', true)->sortBy('name')->values();

        $seasonal = $publicOccasions
            ->map(fn (Occasion $o) => ['occasion' => $o, 'date' => $o->nextDate()])
            ->filter(fn ($s) => $s['date'] !== null)
            ->sortBy('date')->take(4)->values();

        return view('pages.public.home', [
            'seasonal' => $seasonal,
            'publicOccasions' => $publicOccasions,
            'personalOccasions' => $personalOccasions,
            'categories' => Category::active()->withCount(['products' => fn ($q) => $q->available()])->get(),
            'featured' => Product::available()->with(['store', 'category'])->latest()->take(8)->get(),
            'stores' => Store::selling()->withCount(['products' => fn ($q) => $q->available()])->latest('approved_at')->take(4)->get(),
            'groupGiftCount' => GroupGift::where('status', 'completed')->count(),
        ]);
    }
}
