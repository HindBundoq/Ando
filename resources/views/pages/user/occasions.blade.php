<x-layouts.app :title="__('My occasions')">
    <div class="container py-5" style="max-width:900px">
        <h1 class="section-title mb-1">{{ __('My occasions') }}</h1>
        <p class="lead-muted mb-4">{{ __('Save your special days. When reminders are on, your followers hear about it :days days before.', ['days' => config('wishly.occasion_reminder_days_before')]) }}</p>
        <form method="POST" action="{{ route('user-occasions.store') }}" class="surface p-3 p-md-4 mb-4">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-5" data-occasion-picker>
                    <label for="my-occasion-search" class="form-label">{{ __('Search occasions in Arabic or English') }}</label>
                    <input type="search" class="form-control mb-2" id="my-occasion-search" dir="auto" data-occasion-search autocomplete="off">
                    <p class="small text-secondary" data-occasion-empty hidden>{{ __('No matching occasions.') }}</p>
                    <x-field name="occasion_id" type="select" :label="__('Occasion')" required>
                        <option value="">{{ __('Choose…') }}</option>
                        @foreach($types as $t)<option value="{{ $t->id }}" data-occasion-option data-search-text="{{ $t->name }} {{ __($t->name, [], 'ar') }} {{ __($t->name, [], 'en') }}" @selected(old('occasion_id') == $t->id)>{{ __($t->name) }}</option>@endforeach
                    </x-field>
                </div>
                <div class="col-md-4"><x-field name="date" type="date" :label="__('Date')" required /></div>
                <div class="col-md-3 mb-3"><button class="btn btn-primary w-100">{{ __('Add occasion') }}</button></div>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remind_followers" name="remind_followers" value="1" checked>
                <label class="form-check-label" for="remind_followers">{{ __('Remind my followers before this day') }}</label>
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
            <x-empty icon="calendar-heart" :title="__('No occasions yet')" :text="__('Add your birthday so friends never miss it.')" />
        @endforelse
    </div>
</x-layouts.app>
