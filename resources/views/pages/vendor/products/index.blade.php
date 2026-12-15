<x-layouts.dashboard title="Gifts">
    <x-slot:actions><a href="{{ route('vendor.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i><span class="d-none d-sm-inline">Add a gift</span></a></x-slot:actions>
    @include('pages.vendor._store-state', ['store' => auth()->user()->store])
    @if($products->isEmpty())
        <x-empty title="No gifts yet" text="Add your first gift. It goes live as soon as your store is approved.">
            <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">Add a gift</a>
        </x-empty>
    @else
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-wishly table-hover">
                    <thead><tr><th scope="col">Gift</th><th scope="col">Category</th><th scope="col">Price</th><th scope="col">Stock</th><th scope="col">Sold</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
                    <tbody>
                        @foreach($products as $p)
                            <tr>
                                <td><div class="d-flex align-items-center gap-2"><span class="rounded-3 overflow-hidden flex-shrink-0" style="width:44px;height:44px"><x-product-image :product="$p" alt="" class="w-100 h-100 object-fit-cover" /></span><span class="fw-semibold">{{ $p->name }}</span></div></td>
                                <td>{{ $p->category->name }}</td>
                                <td><x-money :amount="$p->price" /></td>
                                <td class="{{ $p->stock === 0 ? 'text-danger fw-semibold' : '' }}">{{ $p->stock }}</td>
                                <td>{{ $p->sold_count }}</td>
                                <td><x-status-badge :status="$p->status" /></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('vendor.products.edit', $p) }}" class="btn btn-sm btn-light">Edit</a>
                                    @unless($p->status === 'blocked')
                                        <form method="POST" action="{{ route('vendor.products.toggle', $p) }}" class="d-inline">@csrf @method('PATCH')
                                            <button class="btn btn-sm btn-light">{{ $p->status === 'active' ? 'Hide' : 'Show' }}</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $products->links() }}</div>
    @endif
</x-layouts.dashboard>
