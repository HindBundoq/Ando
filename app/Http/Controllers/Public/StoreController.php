<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        return view('pages.public.stores.index', [
            'stores' => Store::selling()->withCount(['products' => fn ($q) => $q->available()])->orderBy('name')->paginate(12),
        ]);
    }

    public function show(Store $store): View
    {
        abort_unless($store->isApproved(), 404);

        return view('pages.public.stores.show', [
            'store' => $store,
            'products' => $store->canSell()
                ? $store->products()->available()->with(['store', 'category'])->latest()->paginate(12)
                : collect(),
        ]);
    }
}
