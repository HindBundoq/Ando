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
        // Keep all personal occasions; only show configured public seasons.
        $seasons = config('occasions.home_featured');
        $occasions = Occasion::active()->get();
        $publicOccasions = $occasions->where('is_personal', false)
            ->whereIn('slug', $seasons)
            ->sortBy(fn (Occasion $occasion) => array_search($occasion->slug, $seasons, true))
            ->values();
        $personalOccasions = $occasions->where('is_personal', true)->sortBy('name')->values();

        return view('pages.public.home', [
            'publicOccasions' => $publicOccasions,
            'personalOccasions' => $personalOccasions,
            'categories' => Category::active()->withCount(['products' => fn ($q) => $q->available()])->get(),
            'featured' => Product::available()->with(['store', 'category'])->latest()->take(8)->get(),
            'stores' => Store::selling()->withCount(['products' => fn ($q) => $q->available()])->latest('approved_at')->take(4)->get(),
            'groupGiftCount' => GroupGift::where('status', 'completed')->count(),
        ]);
    }
}
