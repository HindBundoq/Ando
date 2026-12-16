@php
    $editing = $product->exists;
    $currentImage = $editing ? \App\Support\ImageStore::url($product->image_path) : null;
    $pageTitle = __('owner_add_product.'.($editing ? 'edit_title' : 'title'));
    $chosen = old('name') !== null ? (array) old('occasions', []) : ($editing ? $product->occasions->pluck('id')->all() : []);
@endphp
<x-layouts.owner :store="$store" :title="$pageTitle">
    <section class="owner-welcome owner-enter">
        <div><h1><i class="bi bi-box-seam" aria-hidden="true"></i> {{ $pageTitle }}</h1><p>{{ __('owner_add_product.'.($editing ? 'edit_intro' : 'intro')) }}</p></div>
        <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-primary">{{ __('owner_add_product.back') }}</a>
    </section>
    @unless($store->hasActiveSubscription())
        <div class="alert alert-warning">{{ __('owner_add_product.subscription') }}</div>
    @endunless
    <form id="owner-add-product" method="POST" action="{{ $editing ? route('vendor.products.update', $product) : route('vendor.products.store') }}" enctype="multipart/form-data"
        data-current-image="{{ $currentImage }}" data-invalid="{{ __('owner_add_product.invalid_image') }}" data-saving="{{ __('owner_add_product.saving') }}"
        data-ai-unavailable="{{ __('owner_add_product.ai_unavailable') }}" data-empty-stock="{{ __('owner_add_product.empty_stock') }}"
        data-available="{{ __('owner_add_product.available') }}" data-out="{{ __('owner_add_product.out') }}" data-units="{{ __('owner_add_product.units') }}">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="add-product-grid owner-enter">
            <div class="owner-card add-product-editor">
                <div class="add-product-fields">
                    @if($editing)<div class="edit-product-status"><strong>{{ __('owner_products.status') }}</strong> <span class="owner-product-status owner-product-status-{{ $product->status }}">{{ __('owner_products.'.$product->status) }}</span></div>@endif
                    <x-field name="name" :label="__('owner_add_product.name')" :value="$product->name" required maxlength="120" />
                    <div class="add-product-counter"><span data-count-for="f-name">0</span> / 120</div>
                    <x-field name="description" type="textarea" :label="__('owner_add_product.description')" :value="$product->description" required rows="5" maxlength="5000" />
                    <div class="add-product-counter"><span data-count-for="f-description">0</span> / 5000</div>
                    <x-field name="category_id" type="select" :label="__('owner_add_product.category')" required>
                        <option value="">{{ __('owner_add_product.choose') }}</option>
                        @foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ __($category->name) }}</option>@endforeach
                    </x-field>
                    <div class="row g-2">
                        <div class="col-sm-6"><x-field name="price" type="number" :label="__('owner_add_product.price')" :value="$product->price" required step="0.010" min="0.5" max="99999" :help="__('owner_add_product.price_hint')" dir="ltr" /></div>
                        <div class="col-sm-6"><x-field name="stock" type="number" :label="__('owner_add_product.stock')" :value="$product->stock" required min="0" max="100000" step="1" dir="ltr" /></div>
                    </div>
                    <fieldset>
                        <legend class="form-label fs-6">{{ __('owner_add_product.occasions') }}</legend>
                        <div class="add-product-occasions">
                            @foreach($occasions as $occasion)
                                <input type="checkbox" class="btn-check" name="occasions[]" value="{{ $occasion->id }}" id="occ-{{ $occasion->id }}" @checked(in_array($occasion->id, $chosen))>
                                <label class="btn btn-sm btn-outline-primary" for="occ-{{ $occasion->id }}"><i class="bi bi-gift" aria-hidden="true"></i> {{ __($occasion->name) }}</label>
                            @endforeach
                        </div>
                        @error('occasions')<div class="text-danger small">{{ $message }}</div>@enderror
                        @error('occasions.*')<div class="text-danger small">{{ $message }}</div>@enderror
                    </fieldset>
                </div>
                <section class="add-product-upload">
                    <h2><i class="bi bi-image" aria-hidden="true"></i> {{ __('owner_add_product.image') }}</h2>
                    <div class="add-product-drop" id="product-drop">
                        <div class="add-product-image">
                            <img data-add-product-image @if($currentImage) src="{{ $currentImage }}" @else hidden @endif alt="">
                            <span data-add-product-placeholder @if($currentImage) hidden @endif><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
                        </div>
                        <p>{{ __('owner_add_product.upload') }}</p>
                        <x-field name="image" type="file" :label="__('owner_add_product.image')" accept="image/jpeg,image/png,image/webp" :required="!$editing" :help="__('owner_add_product.hint')" />
                        <button type="button" id="product-remove-image" class="btn btn-sm btn-outline-primary" hidden>{{ __('owner_add_product.'.($editing ? 'undo_image' : 'remove')) }}</button>
                        <p id="product-image-error" class="text-danger small" role="alert"></p>
                    </div>
                </section>
            </div>
            <aside class="add-product-aside">
                <section class="owner-card">
                    <h2><i class="bi bi-eye" aria-hidden="true"></i> {{ __('owner_add_product.preview') }}</h2>
                    <p class="owner-muted">{{ __('owner_add_product.preview_hint') }}</p>
                    <div class="add-product-preview">
                        <div class="add-product-image"><img data-add-product-image @if($currentImage) src="{{ $currentImage }}" @else hidden @endif alt=""><span data-add-product-placeholder @if($currentImage) hidden @endif><i class="bi bi-gift" aria-hidden="true"></i></span></div>
                        <div class="add-product-preview-info">
                            <h3 id="preview-product-name" data-empty="{{ __('owner_add_product.empty_name') }}">{{ __('owner_add_product.empty_name') }}</h3>
                            <p id="preview-product-category" data-empty="{{ __('owner_add_product.empty_category') }}" class="owner-muted">{{ __('owner_add_product.empty_category') }}</p>
                            <strong class="owner-product-price"><bdi id="preview-product-price">0.000</bdi> {{ __('owner.currency') }}</strong>
                            <span id="preview-product-stock" class="add-product-stock">{{ __('owner_add_product.empty_stock') }}</span>
                        </div>
                    </div>
                </section>
                <section class="owner-card add-product-ai">
                    <div class="add-product-ai-heading">
                        <img src="{{ asset('images/owner-ai-assistant.svg') }}" alt="" width="105" height="105">
                        <div><h2><i class="bi bi-stars" aria-hidden="true"></i> {{ __('owner_add_product.assistant') }}</h2><p>{{ __('owner_add_product.assistant_desc') }}</p></div>
                    </div>
                    <button type="button" id="product-analyze" class="btn btn-outline-primary w-100" disabled><i class="bi bi-stars" aria-hidden="true"></i> {{ __('owner_add_product.analyze') }}</button>
                    <p id="product-ai-status" class="owner-muted mt-2 mb-0" role="status"></p>
                </section>
            </aside>
        </div>
        <div class="store-save-actions">
            <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-primary">{{ __('owner_add_product.cancel') }}</a>
            <button id="product-publish" type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i> {{ __('owner_add_product.'.($editing ? 'save_changes' : 'publish')) }}</button>
        </div>
    </form>
    <script src="{{ asset('js/owner-add-product.js') }}" defer></script>
</x-layouts.owner>
