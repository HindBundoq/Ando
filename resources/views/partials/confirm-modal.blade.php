<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius:var(--wl-radius-lg)">
            <div class="modal-body p-4">
                <h2 class="h5" id="confirmTitle">{{ __('Are you sure?') }}</h2>
                <p class="text-secondary mb-0" data-confirm-text></p>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('Keep it') }}</button>
                <button type="button" class="btn btn-primary" data-confirm-ok>{{ __('Yes, continue') }}</button>
            </div>
        </div>
    </div>
</div>
