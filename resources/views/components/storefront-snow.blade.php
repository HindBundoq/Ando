{{-- Decorative only: enabled by JavaScript unless reduced motion is requested. --}}
<div class="storefront-snow" data-storefront-snow aria-hidden="true" hidden>
    @for($i = 0; $i < 24; $i++)
        <span style="--flake-x: {{ ($i * 37 + 7) % 100 }}%; --flake-size: {{ 2 + $i % 4 }}px; --flake-duration: {{ 13 + $i % 9 }}s; --flake-delay: -{{ ($i * 7) % 21 }}s; --flake-drift: {{ ($i % 2 ? -1 : 1) * (14 + $i % 25) }}px;"></span>
    @endfor
</div>
