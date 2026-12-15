<x-layouts.dashboard title="Group gifts" area="admin">
    @include('pages.admin._filters', ['route' => 'admin.group-gifts.index', 'current' => $status, 'options' => ['' => 'All', 'funding' => 'Collecting', 'completed' => 'Completed', 'cancelled' => 'Cancelled']])
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-wishly">
                <thead><tr><th scope="col">Gift</th><th scope="col">For</th><th scope="col">Started by</th><th scope="col">Progress</th><th scope="col">Deadline</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    @forelse($groupGifts as $g)
                        <tr>
                            <td><a href="{{ route('group-gifts.show', $g) }}" class="fw-semibold">{{ $g->wishlistItem->product->name }}</a></td>
                            <td class="small">{{ $g->wishlistItem->user->full_name }}</td>
                            <td class="small">{{ $g->creator->full_name }}</td>
                            <td style="min-width:140px"><div class="progress-gift" style="height:8px"><span style="width:{{ $g->progressPercent() }}%"></span></div><span class="small">{{ $g->progressPercent() }}%</span></td>
                            <td class="small text-nowrap">{{ $g->deadline_at->format('j M Y') }}</td>
                            <td><x-status-badge :status="$g->status" />@if($g->cancel_reason)<span class="small text-secondary d-block">{{ str_replace('_', ' ', $g->cancel_reason) }}</span>@endif</td>
                            <td class="text-end">
                                @if($g->isFunding())
                                    <form method="POST" action="{{ route('admin.group-gifts.cancel', $g) }}" data-confirm="Cancel this group gift? All contributors will be refunded.">@csrf @method('PATCH')<button class="btn btn-sm btn-light text-danger">Cancel</button></form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-secondary">No group gifts here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $groupGifts->links() }}</div>
</x-layouts.dashboard>
