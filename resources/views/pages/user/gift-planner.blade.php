<x-layouts.app :title="__('Gift Planner')">
    <section class="container py-5">
        <x-gift-experience-hero :heading="__('Gift Planner')" :description="__('Plan gifts privately and track your budget.')" icon="calendar-heart">
            <a class="btn btn-light mt-3" href="{{ route('user-occasions.index') }}">{{ __('My occasions') }}</a>
        </x-gift-experience-hero>
        <x-gift-experience-nav />
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
        <form method="POST" action="{{ route('gift-planner.store') }}" class="card p-4 mb-4">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="recipient">{{ __('Recipient') }}</label><input id="recipient" name="recipient" class="form-control" required maxlength="100" value="{{ old('recipient') }}"></div>
                <div class="col-md-6"><label class="form-label" for="gift_date">{{ __('Gift date') }}</label><input id="gift_date" name="gift_date" type="date" class="form-control" required min="{{ now()->toDateString() }}" value="{{ old('gift_date', now()->toDateString()) }}"></div>
                <div class="col-md-6"><label class="form-label" for="user_occasion_id">{{ __('Link personal occasion (overrides date)') }}</label><select id="user_occasion_id" name="user_occasion_id" class="form-select"><option value="">{{ __('None') }}</option>@foreach($occasions as $occasion)<option value="{{ $occasion->id }}" @selected(old('user_occasion_id') == $occasion->id)>{{ __($occasion->occasion->name) }} — {{ $occasion->nextDate()->toDateString() }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label" for="budget">{{ __('Budget') }} (JOD)</label><input id="budget" name="budget" type="number" min="0" step="0.001" max="9999999" required class="form-control" value="{{ old('budget') }}"></div>
                <div class="col-12"><label class="form-label" for="product_id">{{ __('Choose a gift') }}</label><select id="product_id" name="product_id" class="form-select"><option value="">{{ __('None') }}</option>@foreach($products as $product)<option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} — {{ $product->price }} JOD</option>@endforeach</select></div>
            </div>
            <button class="btn btn-primary mt-3">{{ __('Save gift plan') }}</button>
        </form>
        @forelse($plans as $plan)
            @php($spentPercent = (float) $plan->budget > 0 ? min(100, max(0, (float) $plan->cost / (float) $plan->budget * 100)) : ((float) $plan->cost > 0 ? 100 : 0))
            <article class="card p-3 mb-3">
                <h2 class="h5">{{ $plan->recipient }}</h2>
                <p>{{ $plan->gift_date->toDateString() }} · {{ __('Days remaining') }}: {{ max(0, (int) now()->startOfDay()->diffInDays($plan->gift_date, false)) }}</p>
                @if($plan->userOccasion)<p>{{ __($plan->userOccasion->occasion->name) }}</p>@endif
                @if($plan->product)<p>{{ $plan->product->name }}</p>@endif
                <p>{{ __('Budget') }}: {{ $plan->budget }} JOD · {{ __('Remaining budget') }}: {{ number_format((float)$plan->budget - (float)$plan->cost, 3) }} JOD</p>
                <div class="progress mb-3" role="progressbar" aria-label="{{ __('Budget used') }}" aria-valuenow="{{ round($spentPercent) }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar {{ $plan->cost > $plan->budget ? 'bg-danger' : 'bg-success' }}" style="width:{{ $spentPercent }}%"></div>
                </div>
                @if($plan->cost > $plan->budget)<p class="text-danger fw-semibold">{{ __('Over budget') }}</p>@endif
                <form method="POST" action="{{ route('gift-planner.update', $plan) }}" class="row g-2 align-items-end">
                    @csrf @method('PATCH')
                    <div class="col-md-5"><label for="status-{{ $plan->id }}" class="form-label">{{ __('Status') }}</label><select id="status-{{ $plan->id }}" name="status" class="form-select">@foreach(\App\Models\GiftPlan::STATUSES as $status)<option value="{{ $status }}" @selected($plan->status === $status)>{{ __(ucfirst($status)) }}</option>@endforeach</select></div>
                    <div class="col-md-5"><label for="cost-{{ $plan->id }}" class="form-label">{{ __('Gift cost') }} (JOD)</label><input id="cost-{{ $plan->id }}" name="cost" type="number" min="0" max="9999999" step="0.001" required class="form-control" value="{{ $plan->cost }}"></div>
                    <div class="col-md-2"><button class="btn btn-primary">{{ __('Save') }}</button></div>
                </form>
                <form method="POST" action="{{ route('gift-planner.destroy', $plan) }}" class="mt-2">@csrf @method('DELETE')<button class="btn btn-outline-danger">{{ __('Delete') }}</button></form>
            </article>
        @empty
            <p>{{ __('No gift plans yet.') }}</p>
        @endforelse
        {{ $plans->links() }}
    </section>
</x-layouts.app>
