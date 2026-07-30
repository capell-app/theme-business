<header class="rco-shell rco-header">
    <div class="rco-header-inner">
        <a
            class="rco-header-brand"
            href="{{ $homeUrl }}"
        >
            <span
                class="rco-header-mark"
                aria-hidden="true"
                >RR</span
            >
            <span>{{ $brand }}</span>
        </a>

        @if ($hasHeaderWidgets)
            <x-capell::layout.area
                area="header"
                :layout="$layout"
            />
        @else
            <nav
                class="rco-header-navigation"
                aria-label="{{ __('capell-theme-business::sections.navigation.aria_label') }}"
            >
                <ul class="rco-header-links capell-desktop-nav">
                    @foreach ($items as $item)
                        <li>
                            <a
                                href="{{ $item['url'] }}"
                                @if ($item['active'])
                                    aria-current="page"
                                @endif
                            >
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <a
                    class="rco-btn rco-btn-primary rco-header-cta capell-desktop-nav-action"
                    href="{{ $ctaUrl }}"
                >
                    {{ $ctaLabel }}
                </a>

                {!!
                    view('capell-theme-foundation::theme.partials.mobile-navigation', [
                        'links' => $items,
                        'ctaLabel' => $ctaLabel,
                        'ctaUrl' => $ctaUrl,
                    ])->render()
                !!}
            </nav>
        @endif
    </div>
</header>

<span
    id="main-content"
    tabindex="-1"
></span>
