@if($notifications->isEmpty())
    <x-empty icon="bell" :title="__('You\'re all caught up')" :text="__('We\'ll let you know about gifts, occasions and orders here.')" />
@else
    @if(auth()->user()->unreadNotifications()->exists())
        <form method="POST" action="{{ route('notifications.read-all') }}" class="text-end mb-2">@csrf<button class="btn btn-link btn-sm">{{ __('Mark all as read') }}</button></form>
    @endif
    <div class="d-grid gap-2">
        @foreach($notifications as $n)
            <a href="{{ route('notifications.open', $n->id) }}" class="surface d-flex gap-3 p-3 text-decoration-none text-body {{ $n->read_at ? 'opacity-75' : '' }}">
                <span class="kpi__icon flex-shrink-0"><i class="bi bi-{{ $n->data['icon'] ?? 'bell' }}" aria-hidden="true"></i></span>
                <span class="flex-grow-1" style="min-width:0">
                    <span class="d-block fw-semibold">@unless($n->read_at)<span class="visually-hidden">{{ __('Unread:') }} </span>@endunless{{ __($n->data['title'] ?? 'Update') }}</span>
                    <span class="d-block text-secondary small">{{ __($n->data['body'] ?? '') }}</span>
                </span>
                <span class="small text-secondary text-nowrap">{{ $n->created_at->locale(app()->getLocale())->diffForHumans(short: true) }}</span>
                @unless($n->read_at)<span class="rounded-circle bg-primary flex-shrink-0 mt-2" style="width:9px;height:9px" aria-hidden="true"></span>@endunless
            </a>
        @endforeach
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
@endif
