<x-layouts.dashboard title="Users" area="admin">
    <form method="GET" class="d-flex flex-wrap gap-2 mb-3" role="search">
        <label for="q" class="visually-hidden">Search users</label>
        <input id="q" type="search" name="q" value="{{ $search }}" class="form-control" style="max-width:320px" placeholder="Name, username or email">
        <label for="role" class="visually-hidden">Role</label>
        <select id="role" name="role" class="form-select w-auto">
            <option value="">All roles</option>
            @foreach(['user' => 'Personal', 'vendor' => 'Vendor', 'admin' => 'Admin'] as $k => $l)<option value="{{ $k }}" @selected($role === $k)>{{ $l }}</option>@endforeach
        </select>
        <button class="btn btn-primary">Search</button>
    </form>
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-wishly">
                <thead><tr><th scope="col">User</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Joined</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td><div class="d-flex align-items-center gap-2"><x-avatar :user="$u" :size="32" /><span><span class="d-block fw-semibold">{{ $u->full_name }}</span><span class="small text-secondary">{{ '@'.$u->username }}</span></span></div></td>
                            <td class="small">{{ $u->email }}</td>
                            <td>{{ ['user' => 'Personal', 'vendor' => 'Vendor', 'admin' => 'Admin'][$u->role] }}</td>
                            <td class="small text-nowrap">{{ $u->created_at->format('j M Y') }}</td>
                            <td><x-status-badge :status="$u->is_active ? 'active' : 'suspended'" /></td>
                            <td class="text-end">
                                @unless($u->id === auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}" @if($u->is_active) data-confirm="Deactivate {{ $u->full_name }}? They will be logged out and can't sign in." @endif>@csrf @method('PATCH')
                                        <button class="btn btn-sm {{ $u->is_active ? 'btn-light' : 'btn-primary' }}">{{ $u->is_active ? 'Deactivate' : 'Reactivate' }}</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-secondary">No users match.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</x-layouts.dashboard>
