<x-layouts.dashboard :title="$product->exists ? 'Edit gift' : 'Add a gift'">
    <form method="POST" action="{{ $product->exists ? route('vendor.products.update', $product) : route('vendor.products.store') }}" enctype="multipart/form-data" class="row g-3" style="max-width:1100px">
        @csrf @if($product->exists) @method('PUT') @endif
        <div class="col-lg-8">
            <div class="surface p-3 p-md-4">
                <x-field name="name" label="Gift name" :value="$product->name" required maxlength="120" />
                <x-field name="description" type="textarea" label="Description" :value="$product->description" required rows="6" />
                <div class="row g-2">
                    <div class="col-sm-4"><x-field name="price" type="number" label="Price (JOD)" :value="$product->price" required step="0.010" min="0.5" help="Steps of 0.010" /></div>
                    <div class="col-sm-4"><x-field name="stock" type="number" label="Stock" :value="$product->stock ?? 1" required min="0" step="1" /></div>
                    <div class="col-sm-4">
                        <x-field name="category_id" type="select" label="Category" required>
                            <option value="">Choose…</option>
                            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                        </x-field>
                    </div>
                </div>
                <fieldset>
                    <legend class="form-label fs-6">Good for these occasions</legend>
                    @php($chosen = collect(old('occasions', $product->exists ? $product->occasions->pluck('id')->all() : [])))
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($occasions as $o)
                            <input type="checkbox" class="btn-check" name="occasions[]" value="{{ $o->id }}" id="occ-{{ $o->id }}" @checked($chosen->contains($o->id))>
                            <label class="btn btn-sm btn-outline-primary rounded-pill" for="occ-{{ $o->id }}">{{ $o->name }}</label>
                        @endforeach
                    </div>
                </fieldset>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="surface p-3 p-md-4">
                @if($product->exists)<div class="rounded-4 overflow-hidden mb-3" style="aspect-ratio:1"><x-product-image :product="$product" alt="Current photo" class="w-100 h-100 object-fit-cover" /></div>@endif
                <x-field name="image" type="file" label="{{ $product->exists ? 'Replace photo' : 'Photo' }}" accept="image/jpeg,image/png,image/webp" :required="! $product->exists" help="Square images look best. Up to 2 MB." />
                <button class="btn btn-primary w-100">{{ $product->exists ? 'Save changes' : 'Publish gift' }}</button>
                <a href="{{ route('vendor.products.index') }}" class="btn btn-light w-100 mt-2">Cancel</a>
            </div>
        </div>
    </form>
</x-layouts.dashboard>
