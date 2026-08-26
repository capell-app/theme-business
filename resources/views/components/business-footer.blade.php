@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
@endphp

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
            <p class="rco-footer-summary">{{ $summary }}</p>
        </div>

        @if ($hasFooterWidgets)
            <x-capell::layout.area
                area="footer"
                :layout="$layout"
            />
        @else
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
                                        {{ data_get($link, 'label', data_get($link, 'title', '')) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</footer>
