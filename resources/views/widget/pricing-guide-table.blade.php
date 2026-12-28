@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Capell\ThemeBusiness\Support\WidgetContent;

    /**
     * pricing-guide-table — guide prices, capped at 100 rows. A row without a job
     * name shows what it does have.
     *
     * Four variants, branched on the payload's `variant`: "default" (job,
     * price and notes in the shared responsive-table-to-cards primitive),
     * "business-only" (job and price only), "services" (a rate card for a
     * home page: each job with its price, linking to the full price list) and
     * "tiles" (each job with its picture and price, leading to its own page).
     * A job without a picture is a tile of words, never an empty frame.
     */
    $heading = WidgetContent::text($widget->getMeta('heading')) ?: __('capell-theme-business::sections.pricing.heading');
    $summary = WidgetContent::text($widget->getMeta('summary'));
    $variant = $widget->getMeta('variant', 'default');
    $rows = collect(WidgetContent::rows($widget->getMeta('rows'), ...($variant === 'business-only' ? ['job', 'price'] : ['job', 'price', 'notes'])))->take(100);
    $businessName = WidgetContent::text($widget->getMeta('businessName'));
    $listUrl = PublicUrlSanitizer::sanitize($widget->getMeta('listUrl'));

    $headers = $variant === 'business-only'
        ? [__('capell-theme-business::sections.pricing.column_job'), __('capell-theme-business::sections.pricing.column_price')]
        : [__('capell-theme-business::sections.pricing.column_job'), __('capell-theme-business::sections.pricing.column_price'), __('capell-theme-business::sections.pricing.column_notes')];

    $tableRows = $rows->map(fn (array $row): array => $variant === 'business-only'
            ? [data_get($row, 'job', ''), data_get($row, 'price', '')]
            : [data_get($row, 'job', ''), data_get($row, 'price', ''), data_get($row, 'notes', '')])->all();
@endphp

@if ($rows->isNotEmpty())
    <section
        id="pricing-guide-table"
        class="rco-shell rco-section"
        data-widget="pricing-guide-table"
        data-variant="{{ $variant }}"
    >
        <div class="rco-section-inner">
            <div class="rco-section-head">
                <h2>{{ $heading }}</h2>

                @if ($summary !== '')
                    <p class="rco-section-summary">{{ $summary }}</p>
                @endif
            </div>

            @if ($businessName !== '')
                @foreach ($rows->filter(static fn (array $row): bool => filled(data_get($row, 'job'))) as $row)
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

            @if ($variant === 'tiles')
                <ul class="rco-tiles">
                    @foreach ($rows as $row)
                        @php
                            $tilePicture = WidgetContent::picture(data_get($row, 'pictureUpload'), data_get($row, 'picture'));
                            $tileUrl = PublicUrlSanitizer::sanitize(data_get($row, 'url'));
                            $tileJob = WidgetContent::text(data_get($row, 'job'));
                            $tilePrice = WidgetContent::text(data_get($row, 'price'));
                            $tileNotes = WidgetContent::text(data_get($row, 'notes'));
                        @endphp

                        <li
                            class="rco-tile {{ $tilePicture === null ? 'rco-tile--words' : '' }}"
                        >
                            @if ($tilePicture !== null)
                                <x-capell::image-source
                                    class="rco-tile-picture"
                                    :image="$tilePicture"
                                    :alt="WidgetContent::text(data_get($row, 'pictureAlt'))"
                                    width="1600"
                                    height="900"
                                    sizes="(min-width: 64rem) 22rem, (min-width: 40rem) 45vw, 40vw"
                                    loading="lazy"
                                    decoding="async"
                                />
                            @endif

                            <div class="rco-tile-copy">
                                @if ($tileJob !== '')
                                    <h3>
                                        @if ($tileUrl !== null)
                                            <a
                                                href="{{ $tileUrl }}"
                                                >{{ $tileJob }}</a
                                            >
                                        @else
                                            {{ $tileJob }}
                                        @endif
                                    </h3>
                                @endif

                                @if ($tilePrice !== '')
                                    <p class="rco-tile-price">{{ $tilePrice }}</p>
                                @endif

                                @if ($tileNotes !== '')
                                    <p class="rco-tile-notes">{{ $tileNotes }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @elseif ($variant === 'services')
                <ul class="rco-rate-card">
                    @foreach ($rows as $row)
                        <li class="rco-rate">
                            @if (filled(data_get($row, 'job')))
                                <h3 class="rco-rate-job">
                                    @if ($listUrl !== null)
                                        <a
                                            href="{{ $listUrl }}"
                                            >{{ data_get($row, 'job') }}</a
                                        >
                                    @else
                                        {{ data_get($row, 'job') }}
                                    @endif
                                </h3>
                            @endif

                            @if (filled(data_get($row, 'price')))
                                <p class="rco-rate-price">{{ data_get($row, 'price') }}</p>
                            @endif

                            @if (filled(data_get($row, 'notes')))
                                <p class="rco-rate-notes">{{ data_get($row, 'notes') }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>

            @else
                <x-capell-theme-foundation::display.responsive-table-to-cards
                    :headers="$headers"
                    :rows="$tableRows"
                    class="rco-pricing-table"
                />
            @endif

            @if ($listUrl !== null && in_array($variant, ['services', 'tiles'], true))
                <p class="rco-section-more">
                    <a
                        href="{{ $listUrl }}"
                        class="rco-link"
                    >
                        {{ __('capell-theme-business::sections.pricing.list_link') }}
                    </a>
                </p>
            @endif
        </div>
    </section>
@endif
