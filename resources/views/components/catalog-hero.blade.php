@props(['title', 'subtitle' => null, 'media' => null, 'photo' => null])

@php
    $image = $photo ?: ($media ? collect(['webp', 'jpg', 'png'])->map(fn ($ext) => $media.'.'.$ext)
        ->first(fn ($path) => is_file(public_path($path))) : null);
    if ($image && !$photo) $image = asset($image);
    $video = $media && is_file(public_path($media.'.mp4')) ? asset($media.'.mp4') : null;
@endphp

<section class="catalog-hero" data-nav-hero>
    @if($image)
        <img class="catalog-hero__photo" src="{{ $image }}" alt="" fetchpriority="high">
    @endif
    @if($video)
        <video class="catalog-hero__video wishly-hero__video" data-hero-video muted loop playsinline preload="none" aria-hidden="true"
               src="{{ $video }}"></video>
        <button class="btn btn-icon wishly-hero__video-toggle d-none" type="button" data-hero-video-toggle
                data-play-label="{{ __('Play background video') }}" data-pause-label="{{ __('Pause background video') }}"
                aria-label="{{ __('Play background video') }}">
            <i class="bi bi-play-fill" aria-hidden="true"></i>
        </button>
    @endif
    <div class="container container-wide catalog-hero__content">
        <h1>{{ $title }}</h1>
        @if($subtitle)<p>{{ $subtitle }}</p>@endif
        {{ $slot }}
    </div>
</section>
