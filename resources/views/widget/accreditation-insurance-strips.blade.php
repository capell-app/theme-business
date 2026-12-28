@php
    use Capell\ThemeBusiness\Support\WidgetContent;

    /**
     * accreditation-insurance-strips — memberships, certificates and cover.
     *
     * Two variants, branched on the payload's `variant`: "default" (a row of
     * logos or names) and "detailed" (each with one line under it). An
     * optional note stands under the row.
     */
    $heading = WidgetContent::text($widget->getMeta('heading')) ?: __('capell-theme-business::sections.accreditations.heading');
    $note = WidgetContent::text($widget->getMeta('note'));
    $variant = $widget->getMeta('variant', 'default');
    $badges = collect(WidgetContent::rows($widget->getMeta('badges'), 'name'))->take(20);
@endphp

@if ($badges->isNotEmpty())
    <section
        id="accreditation-insurance-strips"
        class="rco-shell rco-section rco-section--compact rco-section--panel"
        data-widget="accreditation-insurance-strips"
        data-variant="{{ $variant }}"
    >
        <div class="rco-section-inner">
            <h2 class="rco-strip-caption">{{ $heading }}</h2>

            <ul
                class="rco-accreditation-strip rco-accreditation-strip--{{ $variant }}"
            >
                @foreach ($badges as $badge)
                    @php
                        $safeBadgeLogo = WidgetContent::picture(data_get($badge, 'logoUpload'), data_get($badge, 'logo'));
                    @endphp

                    <li class="rco-accreditation-badge">
                        @if ($safeBadgeLogo !== null)
                            <x-capell::image-source
                                :image="$safeBadgeLogo"
                                alt="{{ data_get($badge, 'name', '') }}"
                                width="160"
                                height="40"
                                loading="lazy"
                                decoding="async"
                                class="rco-accreditation-logo"
                            />
                        @else
                            <span class="rco-accreditation-name">
                                <x-capell-theme-business::icon
                                    name="guarantee"
                                />
                                {{ data_get($badge, 'name', '') }}
                            </span>
                        @endif

                        @if ($variant === 'detailed' && filled(data_get($badge, 'summary')))
                            <span class="rco-accreditation-summary">
                                {{ data_get($badge, 'summary') }}
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>

            @if ($note !== '')
                <p class="rco-accreditation-note">{{ $note }}</p>
            @endif
        </div>
    </section>
@endif
