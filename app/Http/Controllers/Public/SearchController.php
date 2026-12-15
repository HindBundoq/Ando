<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:80'],
            'type' => ['nullable', 'in:all,products,stores,people'],
        ]);

        $term = trim($data['q']);
        $type = $data['type'] ?? 'all';

        if (mb_strlen($term) < 2) {
            return response()->json(['results' => []]);
        }

        // Escape LIKE wildcards; all user input is bound as a parameter.
        $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
        $limit = $type === 'all' ? 5 : 15;
        $results = collect();

        if (in_array($type, ['all', 'products'], true)) {
            $products = Product::available()->with('store')
                ->where(fn ($query) => $query
                    ->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("description LIKE ? ESCAPE '!'", [$pattern]))
                ->orderBy('name')->limit($limit)->get();

            foreach ($products as $product) {
                $results->push([
                    'type' => 'products',
                    'name' => $product->name,
                    'detail' => $product->store->name.' · '.$product->price.' JOD',
                    'url' => route('products.show', $product),
                ]);
            }
        }

        if (in_array($type, ['all', 'stores'], true)) {
            $stores = Store::selling()
                ->whereRaw("name LIKE ? ESCAPE '!'", [$pattern])
                ->orderBy('name')->limit($limit)->get();

            foreach ($stores as $store) {
                $results->push([
                    'type' => 'stores',
                    'name' => $store->name,
                    'detail' => $store->governorate,
                    'url' => route('stores.show', $store),
                ]);
            }
        }

        if (in_array($type, ['all', 'people'], true)) {
            $viewer = $request->user();
            $people = User::query()->where('role', 'user')->where('is_active', true)
                ->where(function ($query) use ($viewer) {
                    $query->where('wishlist_visibility', 'public');
                    if ($viewer) {
                        $query->orWhere('id', $viewer->id)
                            ->orWhereHas('followers', fn ($followers) => $followers->whereKey($viewer->id));
                    }
                })
                ->where(fn ($query) => $query
                    ->whereRaw("username LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("first_name LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("last_name LIKE ? ESCAPE '!'", [$pattern]))
                ->orderBy('first_name')->limit($limit)
                ->get(['id', 'username', 'first_name', 'last_name']);

            foreach ($people as $person) {
                $results->push([
                    'type' => 'people',
                    'name' => $person->full_name,
                    'detail' => '@'.$person->username,
                    'url' => route('profiles.show', ['user' => $person->username]),
                ]);
            }
        }

        return response()->json(['results' => $results]);
    }
}
