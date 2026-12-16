<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

// "Sell on toGift": creates a business-only vendor account and a pending store.
class ApplicationController extends Controller
{
    public function create(): View
    {
        return view('pages.vendor.apply', ['governorates' => config('wishly.governorates')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'store_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 ]{7,20}$/'],
            'governorate' => ['required', Rule::in(config('wishly.governorates'))],
            'address' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $user = DB::transaction(function () use ($request, $data) {
            $user = new User([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'username' => $this->uniqueUsername($data['store_name']),
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
            $user->role = 'vendor';
            $user->save();

            $store = new Store([
                'name' => $data['store_name'],
                'slug' => $this->uniqueSlug($data['store_name']),
                'description' => $data['description'] ?? null,
                'phone' => $data['phone'],
                'governorate' => $data['governorate'],
                'address' => $data['address'],
                'logo_path' => $request->file('logo')?->store('stores', 'public'),
                'document_path' => $request->file('document')?->store('store-documents', 'local'),
            ]);
            $store->owner_id = $user->id;
            $store->save();

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('vendor.dashboard')->with('success', 'Application received. We will review your store soon.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'store';
        $slug = $base;
        for ($i = 2; Store::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    private function uniqueUsername(string $name): string
    {
        $base = Str::limit(Str::slug($name, '_') ?: 'store', 24, '');
        $username = $base;
        for ($i = 2; User::where('username', $username)->exists(); $i++) {
            $username = "{$base}_{$i}";
        }

        return $username;
    }
}
