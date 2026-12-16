<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return $this->destination($request->user());
        }

        $locale = $request->query('lang', app()->getLocale());
        if (! in_array($locale, ['ar', 'en'], true)) {
            $locale = 'ar';
        }

        $request->session()->put('locale', $locale);
        app()->setLocale($locale);

        return view('pages.vendor.login', ['locale' => $locale]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Use the same credentials, rate limiter and session as personal login.
        $request->authenticate();
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return $this->destination($request->user());
    }

    private function destination(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isVendor()) {
            return redirect()->route('vendor.dashboard');
        }

        if ($user->store?->isApproved()) {
            // The dashboard middleware also checks email verification.
            return redirect()->route('vendor.dashboard');
        }

        // Personal accounts can apply or view their application without a new account.
        return redirect()->route('vendor.application');
    }
}
