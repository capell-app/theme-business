@if ($showsSiteDetails)
    <x-capell::header.index shell-class="rco-shell rco-site-header" />
@else
    <header class="rco-shell rco-header">
        <div
            class="rco-header-inner"
            data-header-row
        >
            <a
                class="rco-header-brand"
                href="{{ $homeUrl }}"
            >
                @if ($mark !== '')
                    <span
                        class="rco-header-mark"
                        aria-hidden="true"
                        >{{ $mark }}</span
                    >
                @endif

                <span>{{ $brand }}</span>
            </a>

            <nav
                class="rco-header-navigation"
                aria-label="{{ __('capell-theme-business::sections.navigation.aria_label') }}"
            >
                <ul class="rco-header-links capell-desktop-nav">
                    @foreach ($items as $item)
                        <li>
                            @if ($item['children'] !== [])
                                {!! view('capell-theme-foundation::theme.partials.desktop-submenu', ['item' => $item])->render() !!}
                            @else
                                <a
                                    href="{{ $item['url'] }}"
                                    @if ($item['active'])
                                        aria-current="page"
                                    @endif
                                >
                                    {{ $item['label'] }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>

                @if ($phoneNumber !== '')
                    <a
                        class="rco-header-phone"
                        data-header-part
                        href="tel:{{ $phoneNumber }}"
                        aria-label="{{ __('capell-theme-business::sections.quote_path.call_cta') }} {{ $phoneNumber }}"
                    >
                        <x-capell-theme-business::icon name="phone" />
                        <span
                            class="rco-header-phone-number"
                            >{{ $phoneNumber }}</span
                        >
                    </a>
                @endif

                @if ($ctaLabel !== '')
                    <a
                        class="rco-btn rco-btn-primary rco-header-cta capell-desktop-nav-action"
                        href="{{ $ctaUrl }}"
                    >
                        {{ $ctaLabel }}
                    </a>
                @endif

                {!!
                    view('capell-theme-foundation::theme.partials.mobile-navigation', [
                        'links' => $items,
                        'ctaLabel' => $ctaLabel,
                        'ctaUrl' => $ctaUrl,
                    ])->render()
                !!}
            </nav>
        </div>
    </header>

    @include('capell-theme-foundation::theme.partials.header-fit')
@endif

<span
    id="main-content"
    tabindex="-1"
></span>
