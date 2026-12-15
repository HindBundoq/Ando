<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Occasion;
use App\Models\UserOccasion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserOccasionController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.user.occasions', [
            'mine' => $request->user()->userOccasions()->with('occasion')->get()
                ->sortBy(fn ($uo) => $uo->nextDate()?->timestamp ?? PHP_INT_MAX),
            'types' => Occasion::active()->personal()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $request->user()->userOccasions()->firstOrCreate(
            ['occasion_id' => $data['occasion_id'], 'date' => $data['date']],
            ['remind_followers' => $request->boolean('remind_followers')],
        );

        return back()->with('success', __('Occasion added.'));
    }

    public function update(Request $request, UserOccasion $userOccasion): RedirectResponse
    {
        abort_unless($userOccasion->user_id === $request->user()->id, 403);

        $userOccasion->update(['remind_followers' => $request->boolean('remind_followers')]);

        return back()->with('success', $userOccasion->remind_followers ? __('Followers will be reminded.') : __('Reminders turned off for this occasion.'));
    }

    public function destroy(Request $request, UserOccasion $userOccasion): RedirectResponse
    {
        abort_unless($userOccasion->user_id === $request->user()->id, 403);

        $userOccasion->delete();

        return back()->with('success', __('Occasion removed.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'occasion_id' => ['required', Rule::exists('occasions', 'id')->where('is_personal', true)->where('is_active', true)],
            'date' => ['required', 'date', 'after:1900-01-01', 'before:2100-01-01'],
        ]);
    }
}
