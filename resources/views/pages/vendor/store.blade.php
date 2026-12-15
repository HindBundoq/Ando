<x-layouts.dashboard title="Store profile">
    @include('pages.vendor._store-state')
    <form method="POST" action="{{ route('vendor.store.update') }}" enctype="multipart/form-data" class="surface p-3 p-md-4" style="max-width:820px">
        @csrf @method('PUT')
        <div class="d-flex align-items-center gap-3 mb-3">
            @php($logo = \App\Support\ImageStore::url($store->logo_path))
            @if($logo)<img src="{{ $logo }}" alt="" width="72" height="72" class="rounded-4 object-fit-cover">@else<span class="avatar" style="width:72px;height:72px;border-radius:1rem;font-size:1.6rem">{{ mb_substr($store->name, 0, 1) }}</span>@endif
            <div class="flex-grow-1"><x-field name="logo" type="file" label="Logo" accept="image/jpeg,image/png,image/webp" /></div>
        </div>
        <x-field name="name" label="Store name" :value="$store->name" required />
        <x-field name="description" type="textarea" label="Description" :value="$store->description" maxlength="2000" />
        <div class="row g-2">
            <div class="col-sm-6"><x-field name="phone" type="tel" label="Phone" :value="$store->phone" required /></div>
            <div class="col-sm-6">
                <x-field name="governorate" type="select" label="Governorate" required>
                    @foreach($governorates as $g)<option @selected(old('governorate', $store->governorate) === $g)>{{ $g }}</option>@endforeach
                </x-field>
            </div>
        </div>
        <x-field name="address" label="Address" :value="$store->address" required />
        <x-field name="document" type="file" label="Commercial registration" accept=".pdf,image/jpeg,image/png" :help="$store->document_path ? 'A document is on file. Upload a new one to replace it.' : 'PDF or image, up to 5 MB.'" />
        <button class="btn btn-primary">{{ $store->status === 'rejected' ? 'Save and resubmit' : 'Save changes' }}</button>
        @if($store->isApproved())<a href="{{ route('stores.show', $store) }}" class="btn btn-light ms-2">View public page</a>@endif
    </form>
</x-layouts.dashboard>
