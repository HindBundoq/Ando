@props(['title', 'subtitle' => null, 'media' => null, 'photo' => null])

@php
    $image = $photo ?: ($media ? collect(['webp', 'jpg', 'png'])->map(fn ($ext) => $media.'.'.$ext)
        ->first(fn ($path) => is_file(public_path($path))) : null);
    if ($image && !$photo) $image = asset($image);
@endphp

<section class="catalog-hero" data-nav-hero>
    @if($image)
        <img class="catalog-hero__photo" src="{{ $image }}" alt="" fetchpriority="high">
    @endif
    <div class="container container-wide catalog-hero__content">
        <h1>{{ $title }}</h1>
        @if($subtitle)<p>{{ $subtitle }}</p>@endif
        {{ $slot }}
    </div>
</section>
