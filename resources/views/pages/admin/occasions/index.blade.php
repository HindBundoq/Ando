<x-layouts.dashboard title="Occasions" area="admin">
    <x-slot:actions><a href="{{ route('admin.occasions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Add public occasion</a></x-slot:actions>
    <div class="table-card" style="max-width:1000px">
        <div class="table-responsive">
            <table class="table table-wishly">
                <thead><tr><th scope="col">Name</th><th scope="col">Type</th><th scope="col">Next date</th><th scope="col">Gifts</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    @foreach($occasions as $o)
                        <tr>
                            <td class="fw-semibold">{{ $o->name }}</td>
                            <td class="small">{{ $o->is_personal ? 'Personal' : ($o->is_recurring ? 'Public, yearly' : 'Public, one-time') }}</td>
                            <td class="small text-nowrap">{{ $o->is_personal ? 'Set by each user' : ($o->nextDate()?->format('j M Y') ?? 'Passed') }}</td>
                            <td>{{ $o->products_count }}</td>
                            <td><x-status-badge :status="$o->is_active ? 'active' : 'inactive'" /></td>
                            <td class="text-end">@unless($o->is_personal)<a href="{{ route('admin.occasions.edit', $o) }}" class="btn btn-sm btn-light">Edit</a>@endunless</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <p class="small text-secondary mt-2">Religious holidays such as the Eids move each year; set this year's date as a one-time occasion.</p>
</x-layouts.dashboard>
