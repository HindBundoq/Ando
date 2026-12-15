<x-layouts.dashboard :title="$category->exists ? 'Edit category' : 'Add category'" area="admin">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="surface p-3 p-md-4" style="max-width:640px">
        @csrf @if($category->exists) @method('PUT') @endif
        <x-field name="name" label="Name" :value="$category->name" required maxlength="60" />
        <x-field name="image" type="file" label="Image" accept="image/jpeg,image/png,image/webp" help="Optional. Shown on the home page." />
        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
            <label class="form-check-label" for="is_active">Visible to shoppers</label>
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Cancel</a>
    </form>
</x-layouts.dashboard>
