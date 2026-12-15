<x-layouts.dashboard title="Reviews" area="admin">
    <div class="d-flex flex-wrap gap-2 mb-3" aria-label="Filter by status">
        @foreach(['flagged' => 'Flagged', 'pending' => 'Pending', 'approved' => 'Published', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('admin.reviews.index', ['status' => $key]) }}" class="chip {{ $status === $key ? 'active' : '' }}">{{ $label }} <span class="text-secondary">{{ $counts[$key] ?? 0 }}</span></a>
        @endforeach
    </div>
    @forelse($reviews as $r)
        <article class="surface p-3 mb-2 d-flex flex-wrap gap-3">
            <x-avatar :user="$r->user" :size="40" />
            <div class="flex-grow-1" style="min-width:240px">
                <p class="mb-1"><strong>{{ $r->user->full_name }}</strong> on <a href="{{ route('products.show', $r->product) }}">{{ $r->product->name }}</a>
                    <span class="ms-1" aria-label="{{ $r->rating }} out of 5">@for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $r->rating ? '-fill' : '' }} text-warning small" aria-hidden="true"></i>@endfor</span></p>
                <p class="mb-1">{{ $r->comment ?: 'No comment.' }}</p>
                @if($r->ai_flag_reason)<p class="small text-warning mb-0"><i class="bi bi-flag-fill" aria-hidden="true"></i> {{ $r->ai_flag_reason }}</p>@endif
            </div>
            <div class="d-flex gap-2 align-items-start">
                @unless($r->moderation_status === 'approved')
                    <form method="POST" action="{{ route('admin.reviews.approve', $r) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-primary">Publish</button></form>
                @endunless
                @unless($r->moderation_status === 'rejected')
                    <form method="POST" action="{{ route('admin.reviews.reject', $r) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-light text-danger">Reject</button></form>
                @endunless
            </div>
        </article>
    @empty
        <x-empty icon="chat-square-heart" title="Nothing to review here" />
    @endforelse
    <div class="mt-3">{{ $reviews->links() }}</div>
</x-layouts.dashboard>
