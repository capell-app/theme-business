@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Capell\FoundationTheme\Support\BreakableAddress;
@endphp

@if ($showsSiteDetails)
    <x-capell::footer.index shell-class="rco-shell rco-site-footer" />
@else
    <footer
        id="footer"
        class="rco-shell rco-footer"
    >
        <h2 class="sr-only">
            {{ __('capell-theme-business::sections.footer.aria_label') }}
        </h2>

        <div class="rco-footer-inner">
            <div class="rco-footer-brand">
                <p class="rco-footer-wordmark">{{ $brand }}</p>
                @if ($summary !== '')
                    <p class="rco-footer-summary">{{ $summary }}</p>
                @endif

                @if ($phoneNumber !== '' || $emailAddress !== '' || $addressLines !== [])
                    <address class="rco-footer-contact">
                        @if ($phoneNumber !== '')
                            <a
                                class="rco-phone-line"
                                href="tel:{{ $phoneNumber }}"
                                >{{ $phoneNumber }}</a
                            >
                        @endif

                        @if ($emailAddress !== '')
                            <a
                                class="rco-link"
                                href="mailto:{{ $emailAddress }}"
                            >
                                <span
                                    >{{ BreakableAddress::html($emailAddress) }}</span
                                >
                            </a>
                        @endif

                        @if ($addressLines !== [])
                            <span class="rco-address">
                                @foreach ($addressLines as $line)
                                    <span>{{ $line }}</span>
                                @endforeach
                            </span>
                        @endif
                    </address>
                @endif
            </div>

            <div class="rco-footer-columns">
                @foreach ($columns as $column)
                    <section>
                        <h3>
                            {{ data_get($column, 'title', data_get($column, 'heading', '')) }}
                        </h3>
                        <ul>
                            @foreach (data_get($column, 'links', []) as $link)
                                @php
                                    $safeFooterLinkUrl = PublicUrlSanitizer::sanitize(
                                        data_get($link, 'url', data_get($link, 'href', '/')),
                                    ) ?? '/';
                                @endphp

                                <li>
                                    <a href="{{ $safeFooterLinkUrl }}">
                                        <span
                                            >{{ BreakableAddress::html(data_get($link, 'label', data_get($link, 'title', ''))) }}</span
                                        >
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach

                @if ($week !== [])
                    <section class="rco-footer-hours">
                        <h3>
                            {{ __('capell-theme-business::sections.availability.hours_label') }}
                        </h3>
                        <x-capell-theme-business::week-hours :week="$week" />
                    </section>
                @endif
            </div>

            @if ($areas !== [] || $legal !== '' || $copyright !== '')
                <div
                    class="rco-footer-base"
                    data-privacy-consent-place
                >
                    @if ($areas !== [])
                        <p>
                            <strong
                                >{{ $areasLabel !== '' ? $areasLabel : __('capell-theme-business::sections.service_areas.heading') }}</strong
                            >
                            {{ implode(', ', $areas) }}
                        </p>
                    @endif

                    @if ($legal !== '')
                        <p>{{ $legal }}</p>
                    @endif

                    @if ($copyright !== '')
                        <p>{{ $copyright }}</p>
                    @endif
                </div>
            @endif
        </div>
    </footer>
@endif

<x-capell-theme-business::contact-bar />
