<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Occasion;
use App\Models\Product;
use App\Support\ImageStore;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.vendor.products.index', [
            'products' => $request->user()->store->products()->with('category')
                ->withCount(['orders as sold_count' => fn ($q) => $q->whereNotIn('status', ['pending_payment', 'cancelled', 'refunded'])])
                ->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('pages.vendor.products.form', $this->formData(new Product));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);

        $product = new Product(collect($data)->except(['image', 'occasions'])->all());
        $product->store_id = $request->user()->store->id;
        $product->slug = $this->uniqueSlug($data['name']);
        $product->image_path = $request->file('image')->store('products', 'public');
        $product->save();
        $product->occasions()->sync($data['occasions'] ?? []);

        return redirect()->route('vendor.products.index')->with('success', 'Gift published.');
    }

    public function edit(Request $request, Product $product): View
    {
        $this->authorizeOwner($request, $product);

        return view('pages.vendor.products.form', $this->formData($product->load('occasions')));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);
        $data = $this->validated($request, false);

        $product->fill(collect($data)->except(['image', 'occasions'])->all());
        $product->image_path = ImageStore::replace($request->file('image'), $product->image_path, 'products');
        $product->save();
        $product->occasions()->sync($data['occasions'] ?? []);

        return redirect()->route('vendor.products.index')->with('success', 'Gift updated.');
    }

    // Vendors switch between active and inactive; a block by an admin cannot be undone here.
    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);

        if ($product->status === 'blocked') {
            return back()->with('error', 'This gift was blocked by Wishly. Contact support to review it.');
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
