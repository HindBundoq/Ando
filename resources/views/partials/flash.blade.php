<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1100" aria-live="polite" aria-atomic="true">
    @foreach(['success' => ['check-circle-fill', 'text-success'], 'error' => ['exclamation-circle-fill', 'text-danger'], 'status' => ['info-circle-fill', 'text-info']] as $key => [$icon, $color])
        @if(session($key) && session($key) !== 'verification-link-sent')
            <div class="toast glass border-0" role="{{ $key === 'error' ? 'alert' : 'status' }}" data-autoshow>
                <div class="toast-body d-flex align-items-start gap-2">
                    <i class="bi bi-{{ $icon }} {{ $color }} fs-5" aria-hidden="true"></i>
                    <span class="flex-grow-1 fw-medium">{{ __(session($key)) }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="{{ __('Close') }}"></button>
                </div>
            </div>
        @endif
    @endforeach
    @if($errors->any() && ! session('error'))
        <div class="toast glass border-0" role="alert" data-autoshow>
            <div class="toast-body d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-circle-fill text-danger fs-5" aria-hidden="true"></i>
                <span class="flex-grow-1 fw-medium">{{ __($errors->first()) }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endif
</div>
