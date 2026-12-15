<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $role = $request->string('role')->toString();

        return view('pages.admin.users', [
            'users' => User::when($search, fn ($q) => $q->where(fn ($w) => $w->where('email', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")->orWhere('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%")))
                ->when(in_array($role, ['user', 'vendor', 'admin'], true), fn ($q) => $q->where('role', $role))
                ->latest()->paginate(20)->withQueryString(),
            'search' => $search,
            'role' => $role,
        ]);
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        abort_if($user->id === $request->user()->id, 422, 'You cannot deactivate yourself.');

        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('success', $user->is_active ? "{$user->full_name} is active again." : "{$user->full_name} was deactivated.");
    }
}
