<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        return redirect()->route(match ($request->user()->role) {
            'admin' => 'admin.dashboard',
            'vendor' => 'vendor.dashboard',
            default => 'home',
        });
    }

    // Preserve old /home links while everyone uses the same storefront home.
    public function index(): RedirectResponse
    {
        return redirect()->route('home');
    }
}
