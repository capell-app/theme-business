<section
    id="emergency-availability-banner"
    class="rco-shell rco-availability-banner {{ $state === null ? '' : 'rco-availability-banner--' . $state }} {{ $isCompact ? 'rco-availability-banner--compact' : '' }}"
    data-widget="emergency-availability-banner"
    aria-label="{{ __('capell-theme-business::sections.availability.aria_label') }}"
>
    <ul class="rco-section-inner rco-availability-list">
        @if ($state !== null)
            <li
                class="rco-availability-item"
                data-availability-state="{{ $state }}"
                @if ($hours !== null)
                    data-opening-hours="{{ json_encode($hours, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) }}"
                @endif
            >
                <span class="rco-availability-icon">
                    <x-capell-theme-business::icon name="hours" />
                </span>
                <span class="rco-availability-copy">
                    <span class="rco-availability-label">
                        @if ($state !== 'hours')
                            <span
                                class="rco-availability-dot"
                                aria-hidden="true"
                            ></span>
                        @endif

                        <span data-opening-state>{{ $label }}</span>
                    </span>

                    @if ($detail !== '' || $hours !== null)
                        <span
                            class="rco-availability-response"
                            data-opening-text
                            >{{ $detail }}</span
                        >
                    @endif
                </span>
            </li>
        @endif

        @foreach ($facts as $fact)
            <li class="rco-availability-item">
                <span class="rco-availability-icon">
                    <x-capell-theme-business::icon :name="$fact['icon']" />
                </span>
                <span class="rco-availability-copy">
                    <span
                        class="rco-availability-label"
                        >{{ $fact['title'] }}</span
                    >

                    @if ($fact['detail'] !== '')
                        <span
                            class="rco-availability-response"
                            >{{ $fact['detail'] }}</span
                        >
                    @endif
                </span>
            </li>
        @endforeach

        @if ($phoneNumber !== '')
            <li class="rco-availability-item">
                <span class="rco-availability-icon">
                    <x-capell-theme-business::icon name="phone" />
                </span>
                <a
                    href="tel:{{ $phoneNumber }}"
                    class="rco-availability-label rco-availability-phone"
                >
                    {{ __('capell-theme-business::sections.quote_path.call_cta') }} {{ $phoneNumber }}
                </a>
            </li>
        @endif
    </ul>
</section>
