<x-layouts.dashboard title="Gifts" area="admin">
    <form method="GET" class="d-flex gap-2 mb-3" role="search">
        <input type="hidden" name="status" value="{{ $status }}">
        <label for="q" class="visually-hidden">Search gifts</label>
        <input id="q" type="search" name="q" value="{{ $search }}" class="form-control" style="max-width:320px" placeholder="Search by name">
        <button class="btn btn-primary">Search</button>
    </form>
    @include('pages.admin._filters', ['route' => 'admin.products.index', 'current' => $status, 'options' => ['' => 'All', 'active' => 'Active', 'inactive' => 'Hidden', 'blocked' => 'Blocked']])
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-wishly">
                <thead><tr><th scope="col">Gift</th><th scope="col">Store</th><th scope="col">Category</th><th scope="col">Price</th><th scope="col">Stock</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td><div class="d-flex align-items-center gap-2"><span class="rounded-3 overflow-hidden flex-shrink-0" style="width:40px;height:40px"><x-product-image :product="$p" alt="" class="w-100 h-100 object-fit-cover" /></span><a href="{{ route('products.show', $p) }}" class="fw-semibold">{{ $p->name }}</a></div></td>
                            <td class="small">{{ $p->store->name }}</td>
                            <td class="small">{{ $p->category->name }}</td>
                            <td><x-money :amount="$p->price" /></td>
                            <td>{{ $p->stock }}</td>
                            <td><x-status-badge :status="$p->status" /></td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.products.block', $p) }}" @if($p->status !== 'blocked') data-confirm="Block {{ $p->name }}? It disappears from Wishly and the vendor can't republish it." @endif>@csrf @method('PATCH')
                                    <button class="btn btn-sm btn-light {{ $p->status === 'blocked' ? '' : 'text-danger' }}">{{ $p->status === 'blocked' ? 'Unblock' : 'Block' }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-secondary">No gifts match.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</x-layouts.dashboard>
