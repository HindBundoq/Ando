<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\StoreService;
use App\Support\ImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function edit(Request $request): View
    {
        return view('pages.vendor.store', [
            'store' => $request->user()->store,
            'governorates' => config('wishly.governorates'),
        ]);
    }

    public function update(Request $request, StoreService $stores): RedirectResponse
    {
        $store = $request->user()->store;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 ]{7,20}$/'],
            'governorate' => ['required', Rule::in(config('wishly.governorates'))],
            'address' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $store->fill(collect($data)->except(['logo', 'document'])->all());
        $store->logo_path = ImageStore::replace($request->file('logo'), $store->logo_path, 'stores');
        $store->document_path = ImageStore::replace($request->file('document'), $store->document_path, 'store-documents', 'local');
        $store->save();

        if ($store->status === 'rejected') {
            $stores->resubmit($store);

            return back()->with('success', 'Changes saved and your application was sent for review again.');
        }

        return back()->with('success', 'Store details saved.');
    }
}
