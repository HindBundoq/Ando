<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Occasion;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'in:active,inactive,blocked'],
            'stock' => ['nullable', 'in:available,low,out'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,best_selling'],
            'view' => ['nullable', 'in:grid,table'],
            'per_page' => ['nullable', 'in:8,12,24'],
        ]);

        $lowStockLimit = 5;
        $products = $store->products();
        $counts = [
            'total' => (clone $products)->count(),
            'active' => (clone $products)->where('status', 'active')->count(),
            'low' => (clone $products)->whereBetween('stock', [1, $lowStockLimit])->count(),
            'out' => (clone $products)->where('stock', 0)->count(),
        ];

        $query = $products->with('category')
            ->withCount(['orders as sold_count' => fn ($q) => $q->whereNotIn('status', ['pending_payment', 'cancelled', 'refunded'])]);

        if (!empty($filters['q'])) {
            $query->where('name', 'like', '%'.$filters['q'].'%');
        }
        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        switch ($filters['stock'] ?? '') {
            case 'available': $query->where('stock', '>', 0); break;
            case 'low': $query->whereBetween('stock', [1, $lowStockLimit]); break;
            case 'out': $query->where('stock', 0); break;
        }
        switch ($filters['sort'] ?? 'newest') {
            case 'price_asc': $query->orderBy('price'); break;
            case 'price_desc': $query->orderByDesc('price'); break;
            case 'best_selling': $query->orderByDesc('sold_count'); break;
            default: $query->latest(); break;
        }

        return view('pages.vendor.products.index', [
            'store' => $store,
            'products' => $query->orderByDesc('id')->paginate((int) ($filters['per_page'] ?? 8))->withQueryString(),
            'categories' => Category::whereHas('products', fn ($q) => $q->where('store_id', $store->id))->orderBy('name')->get(),
            'filters' => $filters,
            'counts' => $counts,
            'lowStockLimit' => $lowStockLimit,
        ]);
    }

    public function create(Request $request): View
    {
        return view('pages.vendor.products.create', array_merge($this->formData(new Product), ['store' => $request->user()->store]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);

        $product = new Product(collect($data)->except(['image', 'occasions'])->all());
        $product->store_id = $request->user()->store->id;
        $product->slug = $this->uniqueSlug($data['name']);
        $path = null;
        try {
            $path = $request->file('image')->store('products', 'public');
            if (!$path) throw new \RuntimeException('Product image upload failed.');
            DB::transaction(function () use ($product, $path, $data) {
                $product->image_path = $path;
                $product->save();
                $product->occasions()->sync($data['occasions'] ?? []);
            });
        } catch (\Throwable $error) {
            if ($path) Storage::disk('public')->delete($path);
            report($error);
            return back()->withInput()->with('error', __('owner_add_product.failed'));
        }

        return redirect()->route('vendor.products.index')->with('success', __('owner_add_product.published'));
    }

    public function edit(Request $request, Product $product): View
    {
        $this->authorizeOwner($request, $product);

        return view('pages.vendor.products.form', array_merge($this->formData($product->load('occasions')), ['store' => $request->user()->store]));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);
        $data = $this->validated($request, false);

        $newPath = null;
        $oldPath = null;
        try {
            if ($request->hasFile('image')) {
                $newPath = $request->file('image')->store('products', 'public');
                if (!$newPath) throw new \RuntimeException('Product image upload failed.');
            }
            DB::transaction(function () use ($product, $data, $newPath, &$oldPath) {
                $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
                $locked->fill(collect($data)->except(['image', 'occasions'])->all());
                if ($newPath) {
                    $oldPath = $locked->image_path;
                    $locked->image_path = $newPath;
                }
                $locked->save();
                $locked->occasions()->sync($data['occasions'] ?? []);
            });
        } catch (\Throwable $error) {
            if ($newPath) Storage::disk('public')->delete($newPath);
            report($error);
            return back()->withInput()->with('error', __('owner_add_product.failed'));
        }
        if ($oldPath && !str_starts_with($oldPath, 'demo/')) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('vendor.products.index')->with('success', __('owner_add_product.updated'));
    }

    // Vendors switch between active and inactive; a block by an admin cannot be undone here.
    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);

        if ($product->status === 'blocked') {
            return back()->with('error', 'This gift was blocked by toGift. Contact support to review it.');
        }

        $product->status = $product->status === 'active' ? 'inactive' : 'active';
        $product->save();

        return back()->with('success', $product->status === 'active' ? 'Gift is visible again.' : 'Gift hidden from shoppers.');
    }

    private function authorizeOwner(Request $request, Product $product): void
    {
        abort_unless($product->store_id === $request->user()->store->id, 403);
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('is_active', true)],
            'price' => ['required', 'numeric', 'min:0.5', 'max:99999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'occasions' => ['nullable', 'array'],
            'occasions.*' => [Rule::exists('occasions', 'id')->where('is_active', true)],
        ]);

        if (! Money::isValidStep($data['price'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['price' => 'Use steps of 0.010 JOD, for example 24.500.']);
        }

        return $data;
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::active()->orderBy('name')->get(),
            'occasions' => Occasion::active()->orderBy('is_personal')->orderBy('name')->get(),
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'gift';
        $slug = $base;
        for ($i = 2; Product::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
