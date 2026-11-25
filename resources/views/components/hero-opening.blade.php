<section
    id="hero"
    class="rco-shell rco-section rco-hero"
    data-widget="hero"
>
    <div class="rco-section-inner rco-hero-grid">
        <div class="rco-hero-copy">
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
                            {{ __('capell-theme-business::sections.availability.call_now') }} {{ $phoneNumber }}
                        </a>
                    @endif
                </div>
            @endif
        </div>

        @if ($mediaUrl !== null)
            <figure class="rco-hero-media">
                <x-capell::image-source
                    class="rco-hero-image"
                    :image="$mediaUrl"
                    :alt="$mediaAlt"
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
