@php
    use Capell\ThemeBusiness\Support\WidgetContent;

    /**
     * before-after-comparison — reuses Foundation's `compare-slider.js`
     * (`role="slider"` and arrow keys); nothing runs unless
     * `[data-compare-slider]` is present.
     *
     * Two variants, branched on the payload's `variant`: "default" (up to two
     * jobs side by side) and "gallery" (smaller pairs, one job per card). A
     * job with one picture shows that picture, without a handle to drag.
     */
    $heading = WidgetContent::text($widget->getMeta('heading')) ?: __('capell-theme-business::sections.before_after.heading');
    $summary = WidgetContent::text($widget->getMeta('summary'));
    $variant = $widget->getMeta('variant', 'default');
    $jobs = collect(WidgetContent::rows($widget->getMeta('jobs'), 'beforeImage', 'beforeUpload', 'afterImage', 'afterUpload'))
        ->take(20)
        ->map(static fn (array $job): array => [
            'title' => WidgetContent::text($job['title'] ?? null),
            'summary' => WidgetContent::text($job['summary'] ?? null),
            'before' => WidgetContent::picture($job['beforeUpload'] ?? null, $job['beforeImage'] ?? null),
            'after' => WidgetContent::picture($job['afterUpload'] ?? null, $job['afterImage'] ?? null),
            'start' => is_numeric($job['start'] ?? null) ? max(10, min(90, (int) $job['start'])) : 50,
        ])
        ->filter(static fn (array $job): bool => $job['before'] !== null || $job['after'] !== null)
        ->map(static fn (array $job): array => [...$job, 'only' => match (null) {
            $job['before'] => 'after',
            $job['after'] => 'before',
            default => null,
        }]);
@endphp

@if ($jobs->isNotEmpty())
    <section
        id="before-after-comparison"
        class="rco-shell rco-section rco-section--band"
        data-widget="before-after-comparison"
        data-variant="{{ $variant }}"
    >
        <div class="rco-section-inner">
            <div class="rco-section-head">
                <h2>{{ $heading }}</h2>

                @if ($summary !== '')
                    <p class="rco-section-summary">{{ $summary }}</p>
                @endif
            </div>

            <div
                class="rco-before-after-grid rco-before-after-grid--{{ $variant }}"
            >
                @foreach ($jobs as $job)
                    <figure class="rco-before-after-card">
                        @if ($job['only'] !== null)
                            <div class="rco-before-after-compare">
                                <x-capell::image-source
                                    class="rco-before-after-layer"
                                    :image="$job[$job['only']]"
                                    alt="{{ $job['title'] === '' ? '' : $job['title'] . ' — ' }}{{ __('capell-theme-business::sections.before_after.' . $job['only'] . '_label') }}"
                                    width="1600"
                                    height="900"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <span
                                    class="rco-before-after-tag rco-before-after-tag--{{ $job['only'] }}"
                                    aria-hidden="true"
                                    >{{ __('capell-theme-business::sections.before_after.' . $job['only'] . '_tag') }}</span
                                >
                            </div>
                        @else
                            <div
                                class="rco-before-after-compare"
                                data-compare-slider
                                data-compare-slider-initial="{{ $job['start'] }}"
                                style="--compare-slider-position: {{ $job['start'] }}%"
                            >
                                <x-capell::image-source
                                    class="rco-before-after-layer"
                                    :image="$job['before']"
                                    alt="{{ $job['title'] }} — {{ __('capell-theme-business::sections.before_after.before_label') }}"
                                    width="1600"
                                    height="900"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <x-capell::image-source
                                    class="rco-before-after-layer rco-before-after-layer-after"
                                    :image="$job['after']"
                                    alt="{{ $job['title'] }} — {{ __('capell-theme-business::sections.before_after.after_label') }}"
                                    width="1600"
                                    height="900"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <span
                                    class="rco-before-after-tag rco-before-after-tag--before"
                                    aria-hidden="true"
                                    >{{ __('capell-theme-business::sections.before_after.before_tag') }}</span
                                >
                                <span
                                    class="rco-before-after-tag rco-before-after-tag--after"
                                    aria-hidden="true"
                                    >{{ __('capell-theme-business::sections.before_after.after_tag') }}</span
                                >
                                <span
                                    class="rco-before-after-handle"
                                    data-compare-slider-handle
                                    role="slider"
                                    tabindex="0"
                                    aria-orientation="horizontal"
                                    aria-label="{{ __('capell-theme-business::sections.before_after.slider_aria_label', ['title' => $job['title']]) }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    aria-valuenow="{{ $job['start'] }}"
                                ></span>
                            </div>
                        @endif

                        @if ($job['title'] !== '' || $job['summary'] !== '')
                            <figcaption>
                                @if ($job['title'] !== '')
                                    <h3>{{ $job['title'] }}</h3>
                                @endif

                                @if ($job['summary'] !== '')
                                    <p>{{ $job['summary'] }}</p>
                                @endif
                            </figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif
