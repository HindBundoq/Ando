@props(['theme'])

<div class="auth-snow" aria-hidden="true">
    @for($i = 0; $i < 42; $i++)
        <span style="--x: {{ ($i * 37 + 11) % 100 }}%; --size: {{ 2 + $i % 4 }}px; --duration: {{ 9 + $i % 13 }}s; --delay: -{{ ($i * 3) % 19 }}s; --drift: {{ ($i % 2 ? -1 : 1) * (14 + $i % 35) }}px;"></span>
    @endfor
</div>
