<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $status = $request->string('status')->toString();

        return view('pages.admin.products', [
            'products' => Product::with(['store', 'category'])
                ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
                ->when(in_array($status, ['active', 'inactive', 'blocked'], true), fn ($q) => $q->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function block(Product $product): RedirectResponse
    {
        $product->status = $product->status === 'blocked' ? 'inactive' : 'blocked';
        $product->save();

        return back()->with('success', $product->status === 'blocked'
            ? "{$product->name} is blocked."
            : "{$product->name} is unblocked. The vendor can publish it again.");
    }
}
