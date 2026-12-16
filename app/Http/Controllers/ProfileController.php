<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Support\ImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Account settings. Accounts are deactivated by admins, not deleted, because orders reference them.
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('pages.settings', [
            'user' => $request->user(),
            'governorates' => config('wishly.governorates'),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->safe()->except('avatar'));
        $user->occasion_reminders = $request->boolean('occasion_reminders');
        $user->avatar_path = ImageStore::replace($request->file('avatar'), $user->avatar_path, 'avatars');

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', __('Settings saved.'));
    }
}
