<x-layouts.dashboard :title="$occasion->exists ? 'Edit occasion' : 'Add public occasion'" area="admin">
    <form method="POST" action="{{ $occasion->exists ? route('admin.occasions.update', $occasion) : route('admin.occasions.store') }}" enctype="multipart/form-data" class="surface p-3 p-md-4" style="max-width:640px">
        @csrf @if($occasion->exists) @method('PUT') @endif
        <x-field name="name" label="Name" :value="$occasion->name" required maxlength="60" />
        <x-field name="date" type="date" label="Date" :value="$occasion->date?->format('Y-m-d')" required />
        <x-field name="image" type="file" label="Banner image" accept="image/jpeg,image/png,image/webp" help="Used in the home page slider." />
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" role="switch" id="is_recurring" name="is_recurring" value="1" @checked(old('is_recurring', $occasion->is_recurring))>
            <label class="form-check-label" for="is_recurring">Same date every year</label>
        </div>
        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $occasion->is_active))>
            <label class="form-check-label" for="is_active">Visible to shoppers</label>
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('admin.occasions.index') }}" class="btn btn-light">Cancel</a>
    </form>
</x-layouts.dashboard>
