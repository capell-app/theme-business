@php
    /**
     * pricing-guide-table — uses the shared Foundation
     * `responsive-table-to-cards` primitive (Wave 2.7) for mobile collapse,
     * capped at <= 100 rows (§0.3).
     *
     * Two variants (theme-bar criterion 3), branched on payload `variant`:
     * "default" (job/price/notes columns) and "business-only" (job/price
     * only, no notes column — used when a page wants a terser guide).
     */
    $heading = $widget->getMeta('heading', __('capell-theme-business::sections.pricing.heading'));
    $summary = $widget->getMeta('summary', __('capell-theme-business::sections.pricing.summary'));
    $variant = $widget->getMeta('variant', 'default');
    $rows = collect($widget->getMeta('rows', []))->take(100);
    $businessName = (string) $widget->getMeta('businessName', '');

    $headers = $variant === 'business-only'
        ? [__('capell-theme-business::sections.pricing.column_job'), __('capell-theme-business::sections.pricing.column_price')]
        : [__('capell-theme-business::sections.pricing.column_job'), __('capell-theme-business::sections.pricing.column_price'), __('capell-theme-business::sections.pricing.column_notes')];

    $tableRows = $rows->map(fn (array $row): array => $variant === 'business-only'
            ? [data_get($row, 'job', ''), data_get($row, 'price', '')]
            : [data_get($row, 'job', ''), data_get($row, 'price', ''), data_get($row, 'notes', '')])->all();
@endphp

<section
    id="pricing-guide-table"
    class="rco-shell rco-section"
    data-widget="pricing-guide-table"
    data-variant="{{ $variant }}"
>
    <div class="rco-section-inner">
        <h2>{{ $heading }}</h2>
        <p class="rco-section-summary">{{ $summary }}</p>

        @if ($businessName !== '')
            @foreach ($rows as $row)
                <x-capell-theme-foundation::structured-data
                    :schema="[
                    '@context' => 'https://schema.org',
                    '@type' => 'Service',
                    'name' => (string) data_get($row, 'job', ''),
                    'description' => (string) data_get($row, 'notes', ''),
                    'provider' => [
                        '@type' => 'LocalBusiness',
                        'name' => $businessName,
                    ],
                ]"
                />
            @endforeach
        @endif

        <x-capell-theme-foundation::display.responsive-table-to-cards
            :headers="$headers"
            :rows="$tableRows"
            class="rco-pricing-table"
        />
    </div>
</section>
