<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse
    {
        abort_if($user->id === $request->user()->id, 422, __('You cannot follow yourself.'));
        abort_unless($user->isPersonal() && $user->is_active, 404);

        $request->user()->following()->syncWithoutDetaching([$user->id]);

        return back()->with('success', __("You're following :name.", ['name' => $user->first_name]));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $request->user()->following()->detach($user->id);

        return back()->with('success', __('You unfollowed :name.', ['name' => $user->first_name]));
    }
}
