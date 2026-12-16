<div class="owner-product-actions">
    <a href="{{ route('vendor.products.edit', $product) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil" aria-hidden="true"></i> {{ __('owner_products.edit') }}</a>
    @unless($product->status === 'blocked')
        <form method="POST" action="{{ route('vendor.products.toggle', $product) }}" @if($product->status === 'active') data-confirm="{{ __('owner_products.hide_confirm') }}" @endif>
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-sm btn-light"><i class="bi bi-{{ $product->status === 'active' ? 'eye-slash' : 'eye' }}" aria-hidden="true"></i> {{ __('owner_products.'.($product->status === 'active' ? 'hide' : 'show')) }}</button>
        </form>
    @endunless
</div>
