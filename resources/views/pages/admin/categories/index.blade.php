<x-layouts.dashboard title="Categories" area="admin">
    <x-slot:actions><a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Add</a></x-slot:actions>
    <div class="table-card" style="max-width:900px">
        <div class="table-responsive">
            <table class="table table-wishly">
                <thead><tr><th scope="col">Name</th><th scope="col">Gifts</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    @foreach($categories as $c)
                        <tr><td class="fw-semibold">{{ $c->name }}</td><td>{{ $c->products_count }}</td><td><x-status-badge :status="$c->is_active ? 'active' : 'inactive'" /></td><td class="text-end"><a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-light">Edit</a></td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <p class="small text-secondary mt-2">Categories are hidden rather than deleted, so past orders keep their history. Hiding one hides its gifts too.</p>
</x-layouts.dashboard>
