@props(['theme'])
@if($theme === 'signin')
    <i class="bi bi-snow auth-panel__flake auth-panel__flake--one" aria-hidden="true"></i>
    <i class="bi bi-snow auth-panel__flake auth-panel__flake--two" aria-hidden="true"></i>
    <i class="bi bi-snow auth-panel__flake auth-panel__flake--three" aria-hidden="true"></i>
@else
    <div class="auth-lights" aria-hidden="true">
        @for($i = 0; $i < 12; $i++)
            <span style="--delay: -{{ $i * 0.35 }}s;"></span>
        @endfor
    </div>
    <svg class="auth-panel__hat" viewBox="0 0 100 80" aria-hidden="true" focusable="false">
        <path d="M12 57Q18 10 46 5Q75 2 88 48L72 49Q61 25 58 37L64 59Z" fill="#a70e29"/>
        <path d="M13 50Q38 55 64 51Q73 50 74 61L73 69Q41 74 12 65Q7 60 13 50Z" fill="#fffaf2"/>
        <circle cx="88" cy="52" r="10" fill="#fffaf2"/>
    </svg>
@endif
