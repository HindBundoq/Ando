@props(['occasion', 'eager' => false])

@php
    $photo = 'images/occasions/'.$occasion->slug.'.webp';
    $artwork = 'images/occasions/'.$occasion->slug.'.svg';
    $custom = $occasion->image_path && !str_starts_with($occasion->image_path, 'demo/');

    $fallback = false;

    if ($custom) {
        $image = \App\Support\ImageStore::url($occasion->image_path);
    } elseif (is_file(public_path($photo))) {
        $image = asset($photo);
    } elseif (is_file(public_path($artwork))) {
        $image = asset($artwork);
    } else {
        $image = asset('images/logo-mark.svg');
        $fallback = true;
    }
@endphp

<img src="{{ $image }}" alt="" width="480" height="320" loading="{{ $eager ? 'eager' : 'lazy' }}" {{ $attributes->class(['occasion-art--fallback' => $fallback]) }}>
