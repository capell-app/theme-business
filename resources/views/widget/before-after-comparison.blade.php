@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    /**
     * before-after-comparison — reuses the shared Wave 2.6 `compare-slider.js`
     * module (`role="slider"` + arrow keys) instead of new comparison JS;
     * nothing runs unless `[data-compare-slider]` is present. Mirrors
     * the former image-led theme's product-credits usage.
     *
     * Two variants (theme-bar criterion 3), branched on payload `variant`:
     * "default" (single large before/after pair) and "gallery" (a grid of
     * several smaller before/after pairs — one job per card).
     */
    $heading = $widget->getMeta('heading', __('capell-theme-business::sections.before_after.heading'));
    $summary = $widget->getMeta('summary', __('capell-theme-business::sections.before_after.summary'));
    $variant = $widget->getMeta('variant', 'default');
    $jobs = collect($widget->getMeta('jobs', []))->take(20);
@endphp

<section
    id="before-after-comparison"
    class="rco-shell rco-section"
    data-widget="before-after-comparison"
    data-variant="{{ $variant }}"
>
    <div class="rco-section-inner">
        <h2>{{ $heading }}</h2>
        <p class="rco-section-summary">{{ $summary }}</p>

        <div
            class="rco-before-after-grid rco-before-after-grid--{{ $variant }}"
        >
            @foreach ($jobs as $job)
                @php
                    $safeBeforeImage = PublicUrlSanitizer::sanitize(data_get($job, 'beforeImage', '')) ?? '';
                    $safeAfterImage = PublicUrlSanitizer::sanitize(data_get($job, 'afterImage', '')) ?? '';
                @endphp

                <figure class="rco-before-after-card">
                    <div
                        class="rco-before-after-compare"
                        data-compare-slider
                        data-compare-slider-initial="50"
                    >
                        <x-capell::image-source
                            class="rco-before-after-layer"
                            :image="$safeBeforeImage"
                            alt="{{ data_get($job, 'title', '') }} — {{ __('capell-theme-business::sections.before_after.before_label') }}"
                            loading="lazy"
                            decoding="async"
                        />
                        <x-capell::image-source
                            class="rco-before-after-layer rco-before-after-layer-after"
                            :image="$safeAfterImage"
                            alt="{{ data_get($job, 'title', '') }} — {{ __('capell-theme-business::sections.before_after.after_label') }}"
                            loading="lazy"
                            decoding="async"
                        />
                        <span
                            class="rco-before-after-handle"
                            data-compare-slider-handle
                            role="slider"
                            tabindex="0"
                            aria-orientation="horizontal"
                            aria-label="{{ __('capell-theme-business::sections.before_after.slider_aria_label', ['title' => data_get($job, 'title', '')]) }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-valuenow="50"
                        ></span>
                    </div>
                    <figcaption>
                        <h3>{{ data_get($job, 'title', '') }}</h3>
                        <p>{{ data_get($job, 'summary', '') }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
