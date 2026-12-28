{{--
    Renders the ways to ask for a quote that `Capell\ThemeBusiness\View\Components\QuoteRequestPath` resolved (never
    this Blade file, and never an `@php` block: see that class's docblock). `$path` is one of "form", "bookings", or
    "mailto".
--}}
<div
    class="rco-quote-path-card"
    data-quote-path="{{ $path }}"
>
    @unless ($showsEveryWay)
        <p class="rco-quote-path-note">
            @if ($path === 'form')
                {{ __('capell-theme-business::sections.quote_path.form_available') }}
            @elseif ($path === 'bookings')
                {{ __('capell-theme-business::sections.quote_path.bookings_available') }}
            @else
                {{ __('capell-theme-business::sections.quote_path.mailto_available') }}
            @endif
        </p>
    @endunless

    @if ($hasQuoteButton())
        <a
            href="{{ $quoteUrl }}"
            class="rco-btn rco-btn-primary"
        >
            {{ $quoteButtonLabel() }}
        </a>
    @endif

    @if ($showsDirectContact() && $phoneNumber !== '')
        <a
            href="tel:{{ $phoneNumber }}"
            class="rco-btn {{ $hasQuoteButton() ? 'rco-btn-secondary' : 'rco-btn-primary' }}"
        >
            <x-capell-theme-business::icon name="phone" />
            {{ __('capell-theme-business::sections.quote_path.call_cta') }} {{ $phoneNumber }}
        </a>
    @endif

    @if ($showsDirectContact() && $emailAddress !== '')
        <a
            href="mailto:{{ $emailAddress }}"
            class="{{ $showsEveryWay ? 'rco-link' : 'rco-btn rco-btn-secondary' }}"
        >
            {{ $showsEveryWay ? $emailAddress : __('capell-theme-business::sections.quote_path.email_cta') }}
        </a>
    @endif
</div>
