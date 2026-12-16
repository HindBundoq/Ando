<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ApplicationController extends Controller
{
    public function landing(Request $request): View
    {
        $locale = $this->locale($request);
        $user = $request->user();
        $store = $user?->store;
        $dashboard = $store && ($user->isVendor() || ($user->isPersonal() && $store->isApproved()));

        return view('pages.vendor.join', [
            'locale' => $locale,
            'ctaUrl' => $dashboard ? route('vendor.dashboard') : route('vendor.application', ['lang' => $locale]),
            'ctaLabel' => __('merchant.'.($dashboard ? 'dashboard' : ($store ? 'status' : 'join'))),
        ]);
    }

    public function create(Request $request): View
    {
        $locale = $this->locale($request);
        $store = $request->user()->store;
        $editing = $store?->status === 'rejected' && $request->boolean('edit');

        if ($store && ! $editing) {
            return view('pages.vendor.application-status', compact('store', 'locale'));
        }

        return view('pages.vendor.apply', [
            'store' => $store,
            'locale' => $locale,
            'governorates' => config('wishly.governorates'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $locale = $this->locale($request);
        $existing = $request->user()->store;

        if ($existing && $existing->status !== 'rejected') {
            return redirect()->route('vendor.application', ['lang' => $locale]);
        }

        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 ]{7,20}$/'],
            'governorate' => ['required', Rule::in(config('wishly.governorates'))],
            'address' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'required' => __('merchant.required'),
            'string' => __('merchant.invalid'),
            'in' => __('merchant.invalid'),
            'max' => __('merchant.max'),
            'image' => __('merchant.image'),
            'file' => __('merchant.invalid'),
            'mimes' => __('merchant.mimes'),
            'phone.regex' => __('merchant.phone_error'),
        ], collect(['store_name', 'description', 'phone', 'governorate', 'address', 'logo', 'document'])
            ->mapWithKeys(fn ($field) => [$field => __('merchant.'.$field)])->all());

        $newFiles = [];
        $oldFiles = [];

        try {
            DB::transaction(function () use ($request, $data, &$newFiles, &$oldFiles) {
                // The owner row serializes submissions; the database also has a unique owner_id.
                $owner = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                $store = $owner->store()->lockForUpdate()->first();

                if ($store && $store->status !== 'rejected') {
                    return;
                }

                if (! $store) {
                    $store = new Store(['slug' => Str::limit(Str::slug($data['store_name']) ?: 'store', 90, '').'-'.Str::lower(Str::random(16))]);
                    $store->owner_id = $owner->id;
                }

                $store->fill([
                    'name' => $data['store_name'],
                    'description' => $data['description'] ?? null,
                    'phone' => $data['phone'],
                    'governorate' => $data['governorate'],
                    'address' => $data['address'],
                ]);

                foreach (['logo' => ['logo_path', 'stores', 'public'], 'document' => ['document_path', 'store-documents', 'local']] as $field => [$column, $directory, $disk]) {
                    if ($request->hasFile($field)) {
                        $path = $request->file($field)->store($directory, $disk);
                        if (! $path) {
                            throw new \RuntimeException('Unable to store application file.');
                        }
                        $newFiles[] = [$disk, $path];
                        if ($store->{$column}) {
                            $oldFiles[] = [$disk, $store->{$column}];
                        }
                        $store->{$column} = $path;
                    }
                }

                $store->status = 'pending';
                $store->rejection_reason = null;
                $store->save();
                // Do not change users.role: this account retains personal features.
            });
        } catch (Throwable $e) {
            foreach ($newFiles as [$disk, $path]) {
                Storage::disk($disk)->delete($path);
            }
            throw $e;
        }

        foreach ($oldFiles as [$disk, $path]) {
            Storage::disk($disk)->delete($path);
        }

        return redirect()->route('vendor.application', ['lang' => $locale])->with('success', __('merchant.received'));
    }

    private function locale(Request $request): string
    {
        // Share the storefront's language preference; keep existing language links working.
        $locale = $request->query('lang', app()->getLocale());
        $locale = in_array($locale, ['ar', 'en'], true) ? $locale : 'ar';
        $request->session()->put('locale', $locale);
        app()->setLocale($locale);

        return $locale;
    }
}
