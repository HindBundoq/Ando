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
        $request->validate(['month' => ['nullable', 'date_format:Y-m', 'regex:/^(19[0-9]{2}|20[0-9]{2})-/']]);
        $month = $request->filled('month') ? \Illuminate\Support\Carbon::createFromFormat('!Y-m', $request->input('month')) : now()->startOfMonth();
        $mine = $request->user()->userOccasions()->with('occasion')->get();
        $calendar = $mine->map(fn ($uo) => ['occasion' => $uo, 'date' => $uo->nextDate($month)])->filter(fn ($entry) => $entry['date']?->isSameMonth($month))->groupBy(fn ($entry) => $entry['date']->day);
        return view('pages.user.occasions', [
            'month' => $month, 'calendar' => $calendar,
            'mine' => $mine
                ->sortBy(fn ($uo) => $uo->nextDate()?->timestamp ?? PHP_INT_MAX),
            'types' => Occasion::active()->personal()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $request->user()->userOccasions()->firstOrCreate(
            ['occasion_id' => $data['occasion_id'], 'date' => $data['date']],
            ['reminder_days' => $data['reminder_days'] ?? 3, 'visibility' => $data['visibility'] ?? 'followers', 'remind_followers' => ($data['visibility'] ?? 'followers') !== 'private' && $request->boolean('remind_followers')],
        );

        return back()->with('success', __('Occasion added.'));
    }

    public function update(Request $request, UserOccasion $userOccasion): RedirectResponse
    {
        abort_unless($userOccasion->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'visibility' => ['sometimes', Rule::in(['public', 'followers', 'private'])],
            'reminder_days' => ['sometimes', 'integer', Rule::in([1, 3, 7, 14])],
            'date' => ['sometimes', 'required', 'date', 'after:1900-01-01', 'before:2100-01-01',
                Rule::unique('user_occasions', 'date')->where('user_id', $userOccasion->user_id)
                    ->where('occasion_id', $userOccasion->occasion_id)->ignore($userOccasion->id)],
        ]);
        $visibility = $data['visibility'] ?? $userOccasion->visibility;
        $userOccasion->update([
            'date' => $data['date'] ?? $userOccasion->date,
            'visibility' => $visibility,
            'reminder_days' => $data['reminder_days'] ?? $userOccasion->reminder_days,
            'remind_followers' => $visibility !== 'private' && $request->boolean('remind_followers'),
        ]);

        return back()->with('success', __('Occasion saved.'));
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
            'visibility' => ['sometimes', Rule::in(['public', 'followers', 'private'])],
            'reminder_days' => ['sometimes', 'integer', Rule::in([1, 3, 7, 14])],
            'occasion_id' => ['required', Rule::exists('occasions', 'id')->where('is_personal', true)->where('is_active', true)],
            'date' => ['required', 'date', 'after:1900-01-01', 'before:2100-01-01'],
        ]);
    }
}
