<x-layouts.app :title="__('Messages')">
    <div class="container py-4" style="max-width:850px">
        <a href="{{ route('messages.index') }}" class="btn btn-glass mb-3">{{ __('Messages') }}</a>
        <div class="card p-3">
            <div class="d-flex align-items-center gap-3 mb-3">@if(isset($store))<i class="bi bi-shop" aria-hidden="true"></i><h1 class="h5 mb-0">{{ $store->name }}</h1>@else<x-avatar :user="$peer" :size="48" /><h1 class="h5 mb-0">{{ $peer->full_name }}</h1>@endif</div>
            <div id="message-log" role="log" aria-live="polite" class="d-flex flex-column gap-2 overflow-auto p-2" style="height: min(55vh,500px)"></div>
            <p id="message-status" role="status" class="small text-danger"></p>
            <form id="message-form" method="POST" action="{{ isset($store) ? route('store-messages.send',$store) : route('messages.store',$peer) }}" data-poll="{{ isset($store) ? route('store-messages.poll',$store) : route('messages.poll',$peer) }}" data-error="{{ __('Unable to load or send messages. Try again.') }}">
                @csrf
                <label for="message-body" class="form-label">{{ __('Message') }}</label>
                <textarea id="message-body" name="body" class="form-control" maxlength="2000" required rows="2"></textarea>
                <button class="btn btn-primary mt-2" type="submit">{{ __('Send message') }}</button>
            </form>
        </div>
    </div>
    @push('scripts')
    <script>
    (() => {
        const form = document.getElementById('message-form'), log = document.getElementById('message-log'), status = document.getElementById('message-status');
        const body = document.getElementById('message-body'), button = form.querySelector('button');
        let cursor = 0, busy = false;
        async function poll() {
            if (busy || document.hidden) return;
            busy = true;
            try {
                const response = await fetch(form.dataset.poll + '?after=' + cursor, {headers:{Accept:'application/json'},cache:'no-store'});
                if (!response.ok) throw Error();
                const rows = await response.json();
                const nearBottom = log.scrollHeight - log.scrollTop - log.clientHeight < 80;
                for (const row of rows) {
                    if (row.id <= cursor) continue;
                    const bubble = document.createElement('div');
                    bubble.className = 'rounded-3 p-2 ' + (row.mine ? 'align-self-end text-white' : 'align-self-start border');
                    if (row.mine) bubble.style.background = '#123D2D';
                    bubble.style.cssText += ';max-width:85%;white-space:pre-wrap;overflow-wrap:anywhere';
                    bubble.textContent = row.body;
                    log.append(bubble); cursor = row.id;
                }
                if (nearBottom) log.scrollTop = log.scrollHeight;
            } catch (_) { status.textContent = form.dataset.error; }
            finally { busy = false; }
        }
        form.addEventListener('submit', async event => {
            event.preventDefault(); if (button.disabled || !body.value.trim()) return;
            button.disabled = true; status.textContent = '';
            try {
                const response = await fetch(form.action,{method:'POST',body:new FormData(form),headers:{Accept:'application/json'}});
                if (!response.ok) throw Error();
                body.value = ''; await poll();
            } catch (_) { status.textContent = form.dataset.error; }
            finally { button.disabled = false; }
        });
        poll(); setInterval(poll, 4000);
    })();
    </script>
    @endpush
</x-layouts.app>
