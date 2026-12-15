@props(['size' => 34, 'word' => true, 'light' => false])
{{-- Animated gift mark, inspired by the approved visual reference. --}}
<span {{ $attributes->merge(['class' => 'brand-mark']) }} @if($light) style="color:#fff" @endif>
    <svg class="brand-gift" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
        <rect x="7" y="19" width="34" height="25" rx="7" fill="var(--wl-cherry)"/>
        <g class="brand-gift__lid" fill="var(--wl-cherry-dark)">
            <rect x="4" y="13" width="40" height="10" rx="5"/>
            <path d="M24 14C10 14 10 3 17 5c3 1 6 5 7 9Zm0 0C38 14 38 3 31 5c-3 1-6 5-7 9Z"/>
        </g>
        <path class="brand-gift__heart" fill="#fff" d="M24 37c-2-2-8-6-8-10a4.5 4.5 0 0 1 8-3 4.5 4.5 0 0 1 8 3c0 4-6 8-8 10Z"/>
    </svg>
    @if($word)<span class="brand-word">wishly</span>@endif
</span>
