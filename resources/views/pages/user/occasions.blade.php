<x-layouts.app :title="__('My occasions')">
    <div class="container py-5 my-occasions-page">
        <h1 class="section-title mb-1">{{ __('My occasions') }}</h1>
        <p class="lead-muted mb-4">{{ __('Save your personal days and celebrations in one place.') }}</p>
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
            <div class="my-occasion-reminder">
                <i class="bi bi-bell my-occasion-reminder__icon" aria-hidden="true"></i>
                <div class="flex-grow-1">
                    <label class="fw-semibold" for="remind_followers">{{ __('Remind my followers') }}</label>
                    <p class="small text-secondary mb-0" id="reminder-description">{{ __('Send an in-app notification to followers who enabled reminders, :days days before the occasion.', ['days' => config('wishly.occasion_reminder_days_before')]) }}</p>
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
                <form method="POST" action="{{ route('user-occasions.update', $uo) }}" class="form-check form-switch m-0">
                    @csrf @method('PATCH')
                    <input class="form-check-input" type="checkbox" role="switch" id="remind-{{ $uo->id }}" name="remind_followers" value="1" @checked($uo->remind_followers) onchange="this.form.submit()">
                    <label class="form-check-label small" for="remind-{{ $uo->id }}">{{ __('Remind followers') }}</label>
                    <noscript><button class="btn btn-sm btn-light ms-2">{{ __('Save') }}</button></noscript>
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
