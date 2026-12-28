@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Capell\ThemeBusiness\Support\WidgetContent;

    /**
     * quote-path-stepper — how a quote works, and how to ask for one. The ways
     * to get in touch come from the `QuoteRequestPath` component (form,
     * bookings, or telephone and email); it prints only what the owner gave.
     * Steps or any one way to get in touch are enough to draw the section.
     *
     * Four variants, branched on the payload's `variant`: "default" (steps
     * under each other), "horizontal" (steps in a row), "band" (no steps: a
     * closing band with the ways to get in touch) and "form" (a form beside the
     * steps and the ways to get in touch). Without a form to draw, "form" is
     * the steps and the ways to get in touch.
     */
    $variant = $widget->getMeta('variant', 'default');
    $isBand = $variant === 'band';
    $heading = WidgetContent::text($widget->getMeta('heading')) ?: ($isBand ? '' : __('capell-theme-business::sections.quote_path.heading'));
    $summary = WidgetContent::text($widget->getMeta('summary'));
    $steps = $isBand ? collect() : collect(WidgetContent::rows($widget->getMeta('steps'), 'title'))->take(10);
    $phoneNumber = WidgetContent::text($widget->getMeta('phoneNumber'));
    $emailAddress = WidgetContent::text($widget->getMeta('emailAddress'));
    $quoteUrl = PublicUrlSanitizer::sanitize($widget->getMeta('quoteUrl')) ?? '';
    $formHandle = $variant === 'form' ? WidgetContent::form($widget->getMeta('form_handle')) : '';
    $hasForm = $formHandle !== '';
    // The same form may stand in two sections of a page. Each is a form of its own, with its own fields.
    $formPlace = implode('|', [$containerKey ?? '', $widget->key, $occurrence ?? 1]);
    $hasContact = $hasForm || $phoneNumber !== '' || $emailAddress !== '' || $quoteUrl !== '';
@endphp

@if ($steps->isNotEmpty() || $hasContact || ($isBand && $heading !== ''))
    <section
        id="{{ $isBand ? 'get-a-quote' : 'quote-path-stepper' }}"
        class="rco-shell rco-section {{ $isBand ? 'rco-quote-band' : 'rco-section--panel' }}"
        data-widget="quote-path-stepper"
        data-variant="{{ $variant }}"
    >
        <div
            class="rco-section-inner {{ $hasForm ? 'rco-quote-with-form' : '' }}"
        >
            @if ($heading !== '' || $summary !== '')
                <div class="rco-section-head">
                    @if ($heading !== '')
                        <h2>{{ $heading }}</h2>
                    @endif

                    @if ($summary !== '')
                        <p class="rco-section-summary">{{ $summary }}</p>
                    @endif
                </div>
            @endif

            @if ($steps->isNotEmpty())
                <ol class="rco-quote-stepper rco-quote-stepper--{{ $variant }}">
                    @foreach ($steps as $index => $step)
                        <li class="rco-quote-step">
                            <span
                                class="rco-quote-step-number"
                                aria-hidden="true"
                                >{{ $index + 1 }}</span
                            >
                            <div class="rco-quote-step-copy">
                                <h3>{{ data_get($step, 'title', '') }}</h3>

                                @if (filled(data_get($step, 'summary')))
                                    <p>{{ data_get($step, 'summary') }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif

            @if ($hasForm)
                <div class="rco-quote-form">
                    <x-capell::form-embed
                        :handle="$formHandle"
                        :instance-id="'quote-' . $formHandle . '-' . hash('crc32b', $formPlace)"
                        :fallback-message="__('capell-theme-business::sections.quote_path.mailto_available')"
                    />
                </div>
            @endif

            <x-capell-theme-business::quote-request-path
                :phone-number="$phoneNumber"
                :email-address="$emailAddress"
                :quote-url="$quoteUrl"
                :quote-label="WidgetContent::text($widget->getMeta('quoteLabel'))"
                :shows-every-way="$isBand || $variant === 'form'"
            />
        </div>
    </section>
@endif
