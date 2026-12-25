<x-layouts.app :title="__('My occasions')">
    <div class="container py-5 my-occasions-page">
        <h1 class="section-title mb-1">{{ __('My occasions') }}</h1>
        <p class="lead-muted mb-4">{{ __('Save your personal days and celebrations in one place.') }}</p>
        <a class="btn btn-primary mb-3" href="{{ route('gift-planner.index') }}">{{ __('Gift Planner') }}</a>
        <section class="surface p-3 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a class="btn btn-light" href="{{ route('user-occasions.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" aria-label="{{ __('Previous month') }}">‹</a>
                <h2 class="h5 mb-0">{{ $month->copy()->locale(app()->getLocale())->translatedFormat('F Y') }}</h2>
                <a class="btn btn-light" href="{{ route('user-occasions.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" aria-label="{{ __('Next month') }}">›</a>
            </div>
            <div style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px">
                @for($i = 0; $i < 7; $i++)
                    <div class="small text-center">{{ $month->copy()->startOfWeek(0)->addDays($i)->locale(app()->getLocale())->translatedFormat('D') }}</div>
                @endfor
                @for($i = 0; $i < $month->dayOfWeek; $i++)<div></div>@endfor
                @for($day = 1; $day <= $month->daysInMonth; $day++)
                    <div class="border rounded p-1 text-center {{ $calendar->has($day) ? 'bg-blush' : '' }}" style="min-height:48px;overflow-wrap:anywhere">
                        <strong>{{ $day }}</strong>
                        @foreach($calendar->get($day, []) as $entry)
                            <div class="small">{{ __($entry['occasion']->occasion->name) }}</div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </section>
        <form method="POST" action="{{ route('user-occasions.store') }}" class="surface p-3 p-md-4 mb-4">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-5" data-my-occasion-picker>
                    <div data-native-occasion>
                        <x-field name="occasion_id" type="select" :label="__('Occasion')" required>
                            <option value="">{{ __('Choose…') }}</option>
                            @foreach([[true, __('Personal occasions')], [false, __('Public occasions')]] as [$personal, $label])
                                @php($group = $types->where('is_personal', $personal))
                                @if($group->isNotEmpty())
                                    <optgroup label="{{ $label }}">
                                        @foreach($group as $t)
                                            <option value="{{ $t->id }}" data-search-text="{{ $t->name }} {{ __($t->name, [], 'ar') }} {{ __($t->name, [], 'en') }} {{ $t->slug }}" @selected(old('occasion_id') == $t->id)>{{ __($t->name) }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </x-field>
                    </div>
                    <div class="mb-3" data-enhanced-occasion hidden>
                        <div class="form-label" id="my-occasion-label">{{ __('Occasion') }} <span class="text-danger" aria-hidden="true">*</span></div>
                        <details class="my-occasion-picker" data-occasion-details>
                            <summary class="form-select my-occasion-picker__trigger @error('occasion_id') is-invalid @enderror"
                                     aria-labelledby="my-occasion-label my-occasion-choice">
                                <span id="my-occasion-choice">{{ __('Choose…') }}</span>
                            </summary>
                            <div class="my-occasion-picker__panel">
                                <div class="my-occasion-picker__search">
                                    <i class="bi bi-search" aria-hidden="true"></i>
                                    <input type="search" class="form-control" dir="auto" data-picker-search
                                           placeholder="{{ __('Search occasions in Arabic or English') }}"
                                           aria-label="{{ __('Search occasions in Arabic or English') }}" autocomplete="off">
                                </div>
                                <div class="my-occasion-picker__options" data-picker-options></div>
                                <p class="small text-secondary p-2 mb-0" role="status" data-picker-empty hidden>{{ __('No matching occasions.') }}</p>
                            </div>
                        </details>
                        <div class="invalid-feedback d-block" role="alert" data-picker-required hidden>{{ __('Please choose an occasion.') }}</div>
                        @error('occasion_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4"><x-field name="date" type="date" :label="__('Date')" required /></div>
                <div class="col-md-3 mb-3"><button class="btn btn-primary w-100">{{ __('Add occasion') }}</button></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="occasion-visibility">{{ __('Occasion visibility') }}</label>
                <select class="form-select" id="occasion-visibility" name="visibility">
                    @foreach(['public' => 'Public', 'followers' => 'Followers', 'private' => 'Private'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('visibility', 'followers') === $value)>{{ __($label) }}</option>
                    @endforeach
                </select>
                <small class="text-secondary">{{ __('Private occasions never send follower reminders.') }}</small>
            </div>
            <div class="mb-3"><label class="form-label" for="reminder-days">{{ __('Reminder timing') }}</label>
                <select class="form-select" name="reminder_days" id="reminder-days">
                    @foreach([1, 3, 7, 14] as $days)
                        <option value="{{ $days }}" @selected((int) old('reminder_days', 3) === $days)>{{ __(':days day(s) before', ['days' => $days]) }}</option>
                    @endforeach
                </select></div>
            <div class="my-occasion-reminder">
                <i class="bi bi-bell my-occasion-reminder__icon" aria-hidden="true"></i>
                <div class="flex-grow-1">
                    <label class="fw-semibold" for="remind_followers">{{ __('Remind my followers') }}</label>
                    <p class="small text-secondary mb-0" id="reminder-description">{{ __('Choose when followers receive reminders for each occasion.') }}</p>
                </div>
                <div class="form-check form-switch m-0">
                    <input type="hidden" name="remind_followers" value="0">
                    <input type="checkbox" role="switch" class="form-check-input" id="remind_followers" name="remind_followers" value="1" aria-describedby="reminder-description" @checked(old('remind_followers', true))>
                </div>
            </div>
        </form>
        @forelse($mine as $uo)
            @php($next = $uo->nextDate())
            <div class="surface p-3 mb-2 d-flex flex-wrap align-items-center gap-3">
                <div class="text-center rounded-3 bg-blush px-2 py-1" style="min-width:60px">
                    <div class="small fw-bold text-cherry">{{ $uo->date->locale(app()->getLocale())->translatedFormat('M') }}</div>
                    <div class="fs-4 fw-bold lh-1">{{ $uo->date->format('j') }}</div>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ __($uo->occasion->name) }}</div>
                    <div class="small text-secondary">{{ $next ? ($next->isToday() ? __('Today!') : __('Next: :date', ['date' => $next->locale(app()->getLocale())->translatedFormat('j M Y')])) : __('Passed on :date', ['date' => $uo->date->locale(app()->getLocale())->translatedFormat('j M Y')]) }}</div>
                </div>
                <form method="POST" action="{{ route('user-occasions.update', $uo) }}" class="d-grid gap-2">
                    @csrf @method('PATCH')
                    <label class="form-label mb-0" for="date-{{ $uo->id }}">{{ __('Date') }}</label>
                    <input class="form-control" type="date" id="date-{{ $uo->id }}" name="date" value="{{ $uo->date->format('Y-m-d') }}" required>
                    <label class="form-label mb-0" for="visibility-{{ $uo->id }}">{{ __('Occasion visibility') }}</label>
                    <select class="form-select" id="visibility-{{ $uo->id }}" name="visibility">
                        @foreach(['public' => 'Public', 'followers' => 'Followers', 'private' => 'Private'] as $value => $label)
                            <option value="{{ $value }}" @selected($uo->visibility === $value)>{{ __($label) }}</option>
                        @endforeach
                    </select>
                    <label class="form-label" for="reminder-days-{{ $uo->id }}">{{ __('Reminder timing') }}</label>
                <select class="form-select" name="reminder_days" id="reminder-days-{{ $uo->id }}">
                    @foreach([1, 3, 7, 14] as $days)
                        <option value="{{ $days }}" @selected((int) $uo->reminder_days === $days)>{{ __(':days day(s) before', ['days' => $days]) }}</option>
                    @endforeach
                </select>
                    <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="remind-{{ $uo->id }}" name="remind_followers" value="1" @checked($uo->remind_followers)>
                    <label class="form-check-label small" for="remind-{{ $uo->id }}">{{ __('Remind followers') }}</label>
                    </div>
                    <button class="btn btn-sm btn-primary">{{ __('Save') }}</button>
                </form>
                <form method="POST" action="{{ route('user-occasions.destroy', $uo) }}" data-confirm="{{ __('Remove :occasion?', ['occasion' => __($uo->occasion->name)]) }}">@csrf @method('DELETE')
                    <button class="btn btn-light btn-icon" aria-label="{{ __('Remove :occasion', ['occasion' => __($uo->occasion->name)]) }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                </form>
            </div>
        @empty
            <x-empty icon="calendar-heart" :title="__('No occasions yet')" :text="__('Add an occasion and choose whether to remind your followers.')" />
        @endforelse
    </div>
</x-layouts.app>
