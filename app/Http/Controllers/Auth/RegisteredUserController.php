<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    private function normalizeUsername(string $username): string
    {
        return strtolower(preg_replace('/\s+/u', '_', trim($username)) ?? $username);
    }

    public function usernameAvailability(Request $request): JsonResponse
    {
        $username = $request->query('username');
        if (! is_string($username)) {
            return response()->json(['available' => false], 422);
        }
        $username = $this->normalizeUsername($username);
        if (! preg_match('/\A[a-z0-9_.]{3,25}\z/', $username)) {
            return response()->json(['available' => false], 422);
        }

        return response()->json(['available' => ! User::where('username', $username)->exists()])
            ->header('Cache-Control', 'no-store');
    }

    // Delivery details are optional here and can be completed later in settings.
    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('username'))) {
            $request->merge(['username' => $this->normalizeUsername($request->input('username'))]);
        }
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'username' => ['required', 'string', 'min:3', 'max:25', 'regex:/\A[a-z0-9_.]+\z/', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::min(8), 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/', 'regex:/[^\p{L}\p{N}\s]/u'],
        ], ['username.regex' => __('Use lowercase letters, numbers, dots and underscores only.'), 'password.regex' => __('Meet all password requirements.')]);

        $user = User::create($data);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
