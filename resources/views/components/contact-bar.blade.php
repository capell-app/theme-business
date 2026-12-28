<div
    class="rco-shell rco-contact-bar"
    role="region"
    aria-label="{{ __('capell-theme-business::sections.contact_bar.aria_label') }}"
>
    @if ($phoneNumber !== '')
        <a
            href="tel:{{ $phoneNumber }}"
            class="rco-btn rco-btn-secondary"
            aria-label="{{ __('capell-theme-business::sections.quote_path.call_cta') }} {{ $phoneNumber }}"
        >
            <x-capell-theme-business::icon name="phone" />
            {{ __('capell-theme-business::sections.quote_path.call_cta') }}
        </a>
    @endif

    @if ($quoteUrl !== null)
        <a
            href="{{ $quoteUrl }}"
            class="rco-btn rco-btn-primary"
        >
            {{ $quoteLabel }}
        </a>
    @endif
</div>
