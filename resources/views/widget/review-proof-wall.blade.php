@php
    /**
     * review-proof-wall — customer reviews grid, capped at <= 50 (§0.3
     * payload cap for client-side-filterable-scale grids).
     *
     * Two variants (theme-bar criterion 3), branched on payload `variant`:
     * "default" (grid of review cards) and "featured" (one large pull-quote
     * review followed by a smaller supporting grid).
     */
    $heading = $widget->getMeta('heading', __('capell-theme-business::sections.reviews.heading'));
    $summary = $widget->getMeta('summary', __('capell-theme-business::sections.reviews.summary'));
    $variant = $widget->getMeta('variant', 'default');
    $reviews = collect($widget->getMeta('reviews', []))->take(50);
    $businessName = (string) $widget->getMeta('businessName', '');
    $aggregateRating = $widget->getMeta('aggregateRating', []);
    $ratingValue = data_get($aggregateRating, 'ratingValue');
    $reviewCount = data_get($aggregateRating, 'reviewCount');
    $ratingSourceUrl = $widget->getMeta('ratingSourceUrl');
    $featuredReview = $variant === 'featured' ? $reviews->first() : null;
    $remainingReviews = $variant === 'featured' ? $reviews->skip(1) : $reviews;
@endphp

<section
    id="review-proof-wall"
    class="rco-shell rco-section"
    data-widget="review-proof-wall"
    data-variant="{{ $variant }}"
>
    @if ($businessName !== '' && is_numeric($ratingValue) && is_numeric($reviewCount) && filled($ratingSourceUrl))
        <x-capell-theme-foundation::structured-data
            :schema="[
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $businessName,
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => (float) $ratingValue,
                'reviewCount' => (int) $reviewCount,
            ],
            'sameAs' => (string) $ratingSourceUrl,
        ]"
        />
    @endif
    <div class="rco-section-inner">
        <h2>{{ $heading }}</h2>
        <p class="rco-section-summary">{{ $summary }}</p>

        @if ($featuredReview)
            <blockquote class="rco-review-featured">
                <p>&ldquo;{{ data_get($featuredReview, 'quote', '') }}&rdquo;</p>
                <cite>
                    {{ data_get($featuredReview, 'author', '') }}
                    <span
                        class="rco-review-rating"
                        aria-label="{{ __('capell-theme-business::sections.reviews.rating_aria_label', ['rating' => data_get($featuredReview, 'rating', 5)]) }}"
                    >
                        {{ str_repeat('★', (int) data_get($featuredReview, 'rating', 5)) }}
                    </span>
                </cite>
            </blockquote>
        @endif

        <ul class="rco-review-grid">
            @foreach ($remainingReviews as $review)
                <li class="rco-review-card">
                    <p
                        class="rco-review-rating"
                        aria-label="{{ __('capell-theme-business::sections.reviews.rating_aria_label', ['rating' => data_get($review, 'rating', 5)]) }}"
                    >
                        {{ str_repeat('★', (int) data_get($review, 'rating', 5)) }}
                    </p>
                    <p class="rco-review-quote">&ldquo;{{ data_get($review, 'quote', '') }}&rdquo;</p>
                    <p class="rco-review-author">{{ data_get($review, 'author', '') }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
