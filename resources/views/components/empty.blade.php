@props(['icon' => 'gift', 'title', 'text' => null])
<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
    <h3 class="h5 mt-2 mb-1">{{ $title }}</h3>
    @if($text)<p class="text-secondary mb-3">{{ $text }}</p>@endif
    {{ $slot }}
</div>
