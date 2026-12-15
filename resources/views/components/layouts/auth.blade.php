@props(['title' => null, 'heading', 'sub' => null, 'wide' => false])
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $title ?? $heading])
</head>
<body class="aurora min-vh-100 d-flex flex-column">
    <a href="#main" class="skip-link">Skip to content</a>
    <main id="main" class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container" style="max-width:{{ $wide ? '820px' : '480px' }}">
            <a href="{{ route('home') }}" class="d-inline-block mb-4" aria-label="Wishly home"><x-logo /></a>
            <div class="glass p-4 p-md-5 page-enter">
                <h1 class="h3 mb-1">{{ $heading }}</h1>
                @if($sub)<p class="text-secondary mb-4">{{ $sub }}</p>@endif
                {{ $slot }}
            </div>
        </div>
    </main>
    @include('partials.flash')
</body>
</html>
