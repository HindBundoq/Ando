@props(['size' => 34, 'word' => true, 'light' => false])
{{-- Wishly mark: a gift box whose bow forms a heart. --}}
<span {{ $attributes->merge(['class' => 'brand-mark']) }} @if($light) style="color:#fff" @endif>
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="wl-g" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#c2415c"/><stop offset="1" stop-color="#8a2539"/>
            </linearGradient>
        </defs>
        <rect x="6" y="20" width="36" height="22" rx="6" fill="url(#wl-g)"/>
        <rect x="4" y="15" width="40" height="9" rx="4.5" fill="#d9667e"/>
        <rect x="21.5" y="15" width="5" height="27" fill="#fbeff1" opacity=".9"/>
        <path d="M24 15c-2.4-3.9-9.6-5.6-10.6-1.4-.7 3 3.6 4.4 10.6 1.4Zm0 0c2.4-3.9 9.6-5.6 10.6-1.4.7 3-3.6 4.4-10.6 1.4Z" fill="#a8324a"/>
        <circle cx="24" cy="15" r="2.6" fill="#fbeff1"/>
    </svg>
    @if($word)<span class="brand-word">Wishly</span>@endif
</span>
