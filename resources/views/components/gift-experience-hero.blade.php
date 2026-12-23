@props(['heading', 'description', 'icon' => 'gift'])
<header class="rounded-4 p-4 p-md-5 mb-4 text-white" style="background:linear-gradient(120deg,#40121f,#731f36);border:1px solid #c8a46a">
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-{{ $icon }} fs-1" style="color:#f2d49a" aria-hidden="true"></i>
        <div>
            <h1 class="mb-2">{{ $heading }}</h1>
            <p class="mb-0">{{ $description }}</p>
        </div>
    </div>
    {{ $slot }}
</header>
