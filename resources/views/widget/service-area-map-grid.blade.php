@php
    use Capell\ThemeBusiness\Support\WidgetContent;

    /**
     * service-area-map-grid — the places the business works in, as a compact
     * list beside its heading. Deliberately no map and no client library.
     *
     * Two variants, branched on the payload's `variant`: "default" (names)
     * and "postcode" (names with their postcode district, for trades that
     * quote by postcode).
     */
    $heading = WidgetContent::text($widget->getMeta('heading')) ?: __('capell-theme-business::sections.service_areas.heading');
    $summary = WidgetContent::text($widget->getMeta('summary'));
    $variant = $widget->getMeta('variant', 'default');
    $areas = collect(WidgetContent::rows($widget->getMeta('areas'), 'name'))->take(50);
    $businessName = WidgetContent::text($widget->getMeta('businessName'));
@endphp

@if ($areas->isNotEmpty())
    <section
        id="service-area-map-grid"
        class="rco-shell rco-section"
        data-widget="service-area-map-grid"
        data-variant="{{ $variant }}"
    >
        @if ($businessName !== '')
            <x-capell-theme-foundation::structured-data
                :schema="[
                '@context' => 'https://schema.org',
                '@type' => 'LocalBusiness',
                'name' => $businessName,
                'areaServed' => $areas->pluck('name')->filter()->values()->all(),
            ]"
            />
        @endif
        <div class="rco-section-inner rco-section-inner--split">
            <div class="rco-section-head">
                <h2>{{ $heading }}</h2>

                @if ($summary !== '')
                    <p class="rco-section-summary">{{ $summary }}</p>
                @endif
            </div>

            <ul class="rco-service-area-grid">
                @foreach ($areas as $area)
                    <li class="rco-service-area-card">
                        <x-capell-theme-business::icon name="place" />
                        <span class="rco-service-area-name">
                            {{ data_get($area, 'name', '') }}
                        </span>

                        @if ($variant === 'postcode' && filled(data_get($area, 'postcode')))
                            <span class="rco-service-area-postcode">
                                {{ data_get($area, 'postcode') }}
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
