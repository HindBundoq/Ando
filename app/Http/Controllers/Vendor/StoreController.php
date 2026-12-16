<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\StoreService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

        $newFiles = [];
        $oldFiles = [];
        $resubmitted = false;

        try {
            DB::transaction(function () use ($request, $data, $store, $stores, &$newFiles, &$oldFiles, &$resubmitted) {
                $store = $store->newQuery()->whereKey($store->id)->lockForUpdate()->firstOrFail();
                $store->fill(collect($data)->except(['logo', 'document'])->all());
                foreach (['logo' => ['logo_path', 'stores', 'public'], 'document' => ['document_path', 'store-documents', 'local']] as $field => [$column, $folder, $disk]) {
                    if (!$request->hasFile($field)) continue;
                    $path = $request->file($field)->store($folder, $disk);
                    if (!$path) throw new \RuntimeException('File upload failed.');
                    $newFiles[] = [$disk, $path];
                    if ($store->{$column} && !str_starts_with($store->{$column}, 'demo/')) {
                        $oldFiles[] = [$disk, $store->{$column}];
                    }
                    $store->{$column} = $path;
                }
                $store->save();
                if ($store->status === 'rejected') {
                    $stores->resubmit($store);
                    $resubmitted = true;
                }
            });
        } catch (\Throwable $error) {
            foreach ($newFiles as [$disk, $path]) Storage::disk($disk)->delete($path);
            report($error);
            return back()->withInput()->with('error', __('owner.save_failed'));
        }
        foreach ($oldFiles as [$disk, $path]) Storage::disk($disk)->delete($path);

        return back()->with('success', __('owner.'.($resubmitted ? 'resubmitted' : 'saved')));
    }
}
