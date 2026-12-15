<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Services\StoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StoreController extends Controller
{
    public function __construct(private StoreService $stores) {}

    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        return view('pages.admin.stores.index', [
            'stores' => Store::with('owner')->withCount('products')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->orderByRaw("status = 'pending' desc")->latest()->paginate(20)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Store $store): View
    {
        return view('pages.admin.stores.show', [
            'store' => $store->load('owner')->loadCount('products'),
        ]);
    }

    // Verification documents live on the private disk and are only streamed to admins.
    public function document(Store $store): StreamedResponse
    {
        abort_unless($store->document_path && Storage::disk('local')->exists($store->document_path), 404);

        return Storage::disk('local')->download($store->document_path, 'store-'.$store->id.'-document.'.pathinfo($store->document_path, PATHINFO_EXTENSION));
    }

    public function approve(Store $store): RedirectResponse
    {
        $this->stores->approve($store);

        return back()->with('success', "{$store->name} is approved.");
    }

    public function reject(Request $request, Store $store): RedirectResponse
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);
        $this->stores->reject($store, $data['rejection_reason']);

        return back()->with('success', "{$store->name} was rejected.");
    }

    public function suspend(Store $store): RedirectResponse
    {
        $this->stores->suspend($store);

        return back()->with('success', "{$store->name} is suspended.");
    }
}
