<x-layouts.merchant :locale="$locale" :title="__('merchant.join')" :landing="true">
    <section class="merchant-hero">
        <div class="merchant-container merchant-hero-grid">
            <div class="merchant-hero-copy">
                <span class="merchant-eyebrow"><i class="bi bi-gift" aria-hidden="true"></i> {{ __('merchant.eyebrow') }}</span>
                <h1>{{ __('merchant.headline') }}</h1>
                <p>{{ __('merchant.lead') }}</p>
                <div class="merchant-actions">
                    @unless(auth()->user()?->isAdmin())
                        <a class="merchant-button merchant-button--primary" href="{{ $ctaUrl }}"><i class="bi bi-shop" aria-hidden="true"></i> {{ $ctaLabel }}</a>
                    @endunless
                    <a class="merchant-button merchant-button--outline" href="#merchant-features">{{ __('merchant.discover') }}</a>
                </div>
            </div>
            <figure class="merchant-hero-art">
                <div class="merchant-preview" aria-hidden="true">
                    <aside class="merchant-preview-side"><span>♥</span><b>Wishly</b><i class="bi bi-grid"></i><i class="bi bi-gift"></i><i class="bi bi-bag"></i><i class="bi bi-bar-chart"></i></aside>
                    <div class="merchant-preview-content">
                        <b>{{ __('merchant.preview_welcome') }}</b>
                        <div class="merchant-preview-kpis">
                            @foreach(['products' => 'gift', 'orders' => 'bag', 'sales' => 'graph-up'] as $key => $icon)
                                <div><i class="bi bi-{{ $icon }}"></i><small>{{ __('merchant.preview_'.$key) }}</small><span></span></div>
                            @endforeach
                        </div>
                        <div class="merchant-preview-chart"><small>{{ __('merchant.preview_chart') }}</small><svg viewBox="0 0 300 100"><path d="M0 85 45 65 80 75 125 36 166 53 205 20 245 35 300 8V100H0Z" fill="#780d3014"/><path d="M0 85 45 65 80 75 125 36 166 53 205 20 245 35 300 8" stroke="#780d30" stroke-width="3" fill="none" stroke-linejoin="round"/></svg></div>
                    </div>
                </div>
                <span class="merchant-gift merchant-gift--large" aria-hidden="true"><i class="bi bi-heart-fill"></i></span>
                <span class="merchant-gift merchant-gift--small" aria-hidden="true"></span>
                <figcaption>{{ __('merchant.preview') }}</figcaption>
            </figure>
        </div>
    </section>
    <section class="merchant-container merchant-section" id="merchant-features" aria-labelledby="merchant-features-title">
        <h2 id="merchant-features-title">{{ __('merchant.why') }}</h2>
        <div class="merchant-feature-grid">
            @foreach(['store' => 'shop', 'ai' => 'stars', 'site' => 'window', 'orders' => 'box-seam'] as $key => $icon)
                <article class="merchant-card">
                    <span class="merchant-card-icon"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
                    @if(in_array($key, ['ai', 'site'], true))<small class="merchant-planned">{{ __('merchant.planned') }}</small>@endif
                    <h3>{{ __('merchant.feature_'.$key) }}</h3>
                    <p>{{ __('merchant.feature_'.$key.'_desc') }}</p>
                </article>
            @endforeach
        </div>
    </section>
    <section class="merchant-container merchant-section" id="merchant-steps">
        <h2>{{ __('merchant.how') }}</h2>
        <ol class="merchant-step-grid">
            @foreach([1, 2, 3] as $step)
                <li class="merchant-card"><span class="merchant-step-number">{{ $step }}</span><h3>{{ __('merchant.step'.$step) }}</h3><p>{{ __('merchant.step'.$step.'_desc') }}</p></li>
            @endforeach
        </ol>
    </section>
    <section class="merchant-container merchant-section">
        <div class="merchant-website">
            <div><span class="merchant-planned">{{ __('merchant.planned') }}</span><h2>{{ __('merchant.site_title') }}</h2><p>{{ __('merchant.site_desc') }}</p>
                <ul>@foreach([1,2,3] as $item)<li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ __('merchant.site_'.$item) }}</li>@endforeach</ul>
            </div>
            <div class="merchant-site-preview" aria-hidden="true">
                <div class="merchant-browser"><span>● ● ●</span><b>{{ __('merchant.sample_store') }}</b></div>
                <div class="merchant-site-hero"><i class="bi bi-gift"></i><strong>{{ __('merchant.sample_head') }}</strong></div>
                <div class="merchant-site-products">@foreach(['gift', 'flower1', 'heart'] as $icon)<span><i class="bi bi-{{ $icon }}"></i></span>@endforeach</div>
            </div>
        </div>
    </section>
    <section class="merchant-container merchant-section">
        <div class="merchant-subscription merchant-card">
            <div><h2>{{ __('merchant.subscription') }}</h2><p>{{ __('merchant.subscription_desc') }}</p></div>
            <div><b>{{ __('merchant.trial', ['days' => config('wishly.subscription.trial_days')]) }}</b><p>{{ __('merchant.monthly', ['price' => rtrim(rtrim(number_format(config('wishly.subscription.price'), 3, '.', ''), '0'), '.')]) }}</p></div>
        </div>
    </section>
    <section class="merchant-container merchant-section" id="merchant-faq">
        <h2>{{ __('merchant.faq') }}</h2>
        <div class="merchant-faq">
            @foreach([1,2,3,4] as $item)
                <details><summary>{{ __('merchant.q'.$item) }} <i class="bi bi-chevron-down" aria-hidden="true"></i></summary><p>{{ __('merchant.a'.$item) }}</p></details>
            @endforeach
        </div>
    </section>
    @unless(auth()->user()?->isAdmin())
        <section class="merchant-container merchant-section">
            <div class="merchant-final"><div><h2>{{ __('merchant.ready') }}</h2><p>{{ __('merchant.ready_desc') }}</p></div><a class="merchant-button merchant-button--light" href="{{ $ctaUrl }}"><i class="bi bi-shop" aria-hidden="true"></i> {{ $ctaLabel }}</a></div>
        </section>
    @endunless
</x-layouts.merchant>
