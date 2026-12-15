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
        // The hero slider follows the calendar: the next public occasions, soonest first.
        $seasonal = Occasion::active()->public()->get()
            ->map(fn (Occasion $o) => ['occasion' => $o, 'date' => $o->nextDate()])
            ->filter(fn ($s) => $s['date'] !== null)
            ->sortBy('date')->take(4)->values();

        return view('pages.public.home', [
            'seasonal' => $seasonal,
            'personalOccasions' => Occasion::active()->personal()->get(),
            'categories' => Category::active()->withCount(['products' => fn ($q) => $q->available()])->get(),
            'featured' => Product::available()->with(['store', 'category'])->latest()->take(8)->get(),
            'stores' => Store::selling()->withCount(['products' => fn ($q) => $q->available()])->latest('approved_at')->take(4)->get(),
            'groupGiftCount' => GroupGift::where('status', 'completed')->count(),
        ]);
    }
}
