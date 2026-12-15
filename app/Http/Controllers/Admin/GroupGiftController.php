<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupGift;
use App\Services\GroupGiftService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupGiftController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        return view('pages.admin.group-gifts', [
            'groupGifts' => GroupGift::with(['wishlistItem.product', 'wishlistItem.user', 'creator'])
                ->when(in_array($status, ['funding', 'completed', 'cancelled'], true), fn ($q) => $q->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function cancel(GroupGift $groupGift, GroupGiftService $groupGifts, PaymentService $payments): RedirectResponse
    {
        $groupGifts->cancel($groupGift, 'admin', $payments);

        return back()->with('success', 'Group gift cancelled. Contributions are being refunded.');
    }
}
