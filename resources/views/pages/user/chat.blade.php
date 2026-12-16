<x-layouts.app :title="__('Gift ideas')">
    <div class="container py-5" style="max-width:820px">
        <div class="d-flex align-items-center gap-3 mb-3">
            <span class="d-inline-grid rounded-circle bg-gradient-brand flex-shrink-0" style="width:52px;height:52px;place-items:center"><i class="bi bi-stars fs-4" aria-hidden="true"></i></span>
            <div class="me-auto">
                <h1 class="h3 mb-0">{{ __('Gift ideas assistant') }}</h1>
                <p class="text-secondary small mb-0">{{ __('Describe who you\'re shopping for and your budget. Suggestions come from gifts on toGift.') }}</p>
            </div>
            @if($messages->isNotEmpty())
                <form method="POST" action="{{ route('chat.destroy') }}" data-confirm="{{ __('Clear this conversation?') }}">@csrf @method('DELETE')<button class="btn btn-light btn-sm">{{ __('Start over') }}</button></form>
            @endif
        </div>
        @unless($configured)
            <div class="alert alert-warning">{{ __('The assistant isn\'t connected yet. An administrator needs to add the AI key.') }}</div>
        @endunless
        <div class="surface p-3 p-md-4 mb-3 d-flex flex-column gap-3" style="min-height:320px" aria-live="polite">
            @forelse($messages as $m)
                <div class="d-flex {{ $m->role === 'user' ? 'justify-content-end' : '' }}" @if($loop->last) id="latest" @endif>
                    <div class="p-3 rounded-4 {{ $m->role === 'user' ? 'bg-gradient-brand' : 'bg-blush' }}" style="max-width:85%;white-space:pre-line" dir="auto">{{ $m->content }}</div>
                </div>
            @empty
                <div class="text-center text-secondary my-auto">
                    <p class="mb-3">{{ __('Try one of these:') }}</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        @foreach(['A birthday gift for my sister who loves skincare, under 30 JOD', 'Something for a new home, around 50 JOD', 'A graduation gift for a friend into tech'] as $idea)
                            <button type="button" class="chip" onclick="document.getElementById('message').value=this.textContent.trim();document.getElementById('message').focus()">{{ __($idea) }}</button>
                        @endforeach
                    </div>
                </div>
            @endforelse
        </div>
        <form method="POST" action="{{ route('chat.store') }}" class="d-flex gap-2" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').innerHTML='<span class=&quot;spinner-border spinner-border-sm&quot;></span>'">
            @csrf
            <label for="message" class="visually-hidden">{{ __('Your message') }}</label>
            <input id="message" name="message" class="form-control form-control-lg @error('message') is-invalid @enderror" placeholder="{{ __('Who are you shopping for?') }}" maxlength="1000" required autocomplete="off" @disabled(! $configured)>
            <button class="btn btn-primary btn-lg flex-shrink-0" aria-label="{{ __('Send') }}" @disabled(! $configured)><i class="bi bi-send" aria-hidden="true"></i></button>
        </form>
        @error('message')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</x-layouts.app>
