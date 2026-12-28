<section
    id="hero"
    class="rco-shell rco-section rco-hero"
    data-widget="hero"
>
    <div
        class="rco-section-inner rco-hero-grid {{ $picture === null ? 'rco-hero-grid--words-only' : '' }}"
    >
        <div class="rco-hero-copy">
            @if ($hasBackLink())
                <a
                    href="{{ $backUrl }}"
                    class="rco-link rco-back"
                    ><span aria-hidden="true">&larr;</span> {{ $backLabel }}</a
                >
            @endif

            <{{ $headingLevel }}
                class="rco-hero-heading"
                >{{ $heading }}</{{ $headingLevel }}
            >

            @if ($summary !== '')
                <p class="rco-hero-summary">{{ $summary }}</p>
            @endif

            @if ($hasPrimaryAction() || $phoneNumber !== '')
                <div class="rco-hero-actions">
                    @if ($hasPrimaryAction())
                        <a
                            href="{{ $primaryUrl }}"
                            class="rco-btn rco-btn-primary"
                        >
                            {{ $primaryLabel }}
                        </a>
                    @endif

                    @if ($phoneNumber !== '')
                        <a
                            href="tel:{{ $phoneNumber }}"
                            class="rco-btn rco-btn-secondary"
                        >
                            <x-capell-theme-business::icon name="phone" />
                            {{ __('capell-theme-business::sections.quote_path.call_cta') }} {{ $phoneNumber }}
                        </a>
                    @endif
                </div>
            @endif

            @if ($score->rating !== null)
                <p class="rco-hero-score">
                    <x-capell-theme-business::review-stars :score="$score" />

                    @if ($reviewsUrl !== null)
                        <a href="{{ $reviewsUrl }}">{{ $score->text() }}</a>
                    @else
                        <span>{{ $score->text() }}</span>
                    @endif
                </p>
            @endif
        </div>

        @if ($picture !== null)
            <figure class="rco-hero-media">
                <x-capell::image-source
                    class="rco-hero-image"
                    :image="$picture"
                    :alt="$pictureAlt"
                    width="1600"
                    height="1200"
                    sizes="(min-width: 64rem) 36rem, 100vw"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                />
            </figure>
        @endif
    </div>
</section>
