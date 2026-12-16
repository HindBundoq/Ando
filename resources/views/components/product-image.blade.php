@props(['product', 'alt' => null])
@php($url = \App\Support\ImageStore::url($product->image_path))
@if($url)
    <img src="{{ $url }}" alt="{{ $alt ?? __($product->name) }}" loading="lazy" {{ $attributes }}>
@else
    <div class="w-100 h-100 d-grid place-items-center bg-blush text-cherry" style="place-items:center" role="img" aria-label="{{ __($product->name) }}"><i class="bi bi-gift fs-1"></i></div>
@endif
