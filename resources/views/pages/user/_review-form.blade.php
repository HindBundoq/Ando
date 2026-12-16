<form method="POST" action="{{ $action }}">
    @csrf @if($method !== 'POST') @method($method) @endif
    <fieldset class="mb-2">
        <legend class="form-label fs-6">{{ __('Rating') }}</legend>
        <div class="d-flex gap-1">
            @for($i = 1; $i <= 5; $i++)
                <input type="radio" class="btn-check" name="rating" id="rating-{{ $i }}" value="{{ $i }}" @checked(old('rating', $review?->rating) == $i) required>
                <label class="btn btn-light btn-icon" for="rating-{{ $i }}" aria-label="{{ __(':count stars', ['count' => $i]) }}"><i class="bi bi-star-fill text-warning" aria-hidden="true"></i><span class="small ms-1">{{ $i }}</span></label>
            @endfor
        </div>
        @error('rating')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </fieldset>
    <x-field name="comment" type="textarea" :label="__('Comment (optional)')" :value="$review?->comment" rows="3" maxlength="1000" />
    <button class="btn btn-primary w-100">{{ $review ? __('Resubmit review') : __('Post review') }}</button>
</form>
