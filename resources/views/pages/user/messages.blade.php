<x-layouts.app :title="__('Messages')">
    <div class="container py-4" style="max-width:850px;min-height:55vh">
        <h1 class="section-title mb-4">{{ __('Messages') }}</h1>
        <div class="card overflow-hidden shadow-sm">
            @forelse($threads as $thread)
                @php
                    $isStore = $thread->kind === 'store';
                    $peer = $isStore ? $stores->get($thread->peer_id) : $users->get($thread->peer_id);
                    $count = $isStore ? ($storeUnread[$thread->peer_id] ?? 0) : ($unread[$thread->peer_id] ?? 0);
                @endphp
                @continue(!$peer)
                <a class="d-flex align-items-center gap-3 p-3 border-bottom text-decoration-none text-body" href="{{ route($isStore ? 'store-messages.show' : 'messages.show', $peer) }}">
                    @if($isStore)
                        <span class="rounded-circle bg-light d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px"><i class="bi bi-shop fs-4" aria-hidden="true"></i></span>
                    @else
                        <x-avatar :user="$peer" :size="48" />
                    @endif
                    <div class="flex-grow-1 overflow-hidden" style="min-width:0">
                        <strong class="d-block text-truncate">{{ $isStore ? $peer->name : $peer->full_name }}</strong>
                        <div class="small text-muted text-truncate" dir="auto">{{ $thread->body }}</div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <small class="text-muted d-block">{{ \Illuminate\Support\Carbon::parse($thread->created_at)->diffForHumans() }}</small>
                        @if($count)<span class="badge rounded-pill bg-danger">{{ $count }}</span>@endif
                    </div>
                </a>
            @empty
                <div class="text-center p-5">
                    <i class="bi bi-chat-dots display-5 text-muted" aria-hidden="true"></i>
                    <h2 class="h5 mt-3">{{ __('No conversations yet') }}</h2>
                    <p class="text-muted mb-0">{{ __('Open a profile or store to start a conversation.') }}</p>
                </div>
            @endforelse
        </div>
        <div class="mt-3">{{ $threads->links() }}</div>
    </div>
</x-layouts.app>
