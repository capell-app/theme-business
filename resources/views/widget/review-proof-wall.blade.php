@php
    use Capell\ThemeBusiness\Support\ReviewScore;
    use Capell\ThemeBusiness\Support\WidgetContent;

    /**
     * review-proof-wall — customer reviews, capped at 50.
     *
     * Two variants, branched on the payload's `variant`: "default" (a grid of
     * reviews) and "featured" (one large quotation with the others beside
     * it). Stars show only a rating the owner gave.
     */
    $heading = WidgetContent::text($widget->getMeta('heading')) ?: __('capell-theme-business::sections.reviews.heading');
    $summary = WidgetContent::text($widget->getMeta('summary'));
    $variant = $widget->getMeta('variant', 'default');
    $reviews = collect(WidgetContent::rows($widget->getMeta('reviews'), 'quote'))->take(50);
    $businessName = WidgetContent::text($widget->getMeta('businessName'));
    $aggregateRating = $widget->getMeta('aggregateRating', []);
    $ratingValue = data_get($aggregateRating, 'ratingValue');
    $reviewCount = data_get($aggregateRating, 'reviewCount');
    $score = ReviewScore::from($ratingValue, $reviewCount);
    $ratingSourceUrl = $widget->getMeta('ratingSourceUrl');
    $featuredReview = $variant === 'featured' ? $reviews->first() : null;
    $remainingReviews = $variant === 'featured' ? $reviews->skip(1) : $reviews;
@endphp

@if ($reviews->isNotEmpty() || $score->rating !== null)
    <section
        id="review-proof-wall"
        class="rco-shell rco-section rco-section--panel"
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
            <div class="rco-section-head">
                <h2>{{ $heading }}</h2>

                @if ($score->rating !== null)
                    <p class="rco-review-score">
                        <x-capell-theme-business::review-stars
                            :score="$score"
                        />
                        <span>{{ $score->text() }}</span>
                    </p>
                @endif

                @if ($summary !== '')
                    <p class="rco-section-summary">{{ $summary }}</p>
                @endif
            </div>

            <div
                class="rco-reviews {{ $featuredReview !== null && $remainingReviews->isNotEmpty() ? 'rco-reviews--featured' : '' }}"
            >
                @if ($featuredReview !== null)
                    <x-capell-theme-business::review
                        class="rco-review-featured"
                        :review="$featuredReview"
                    />
                @endif

                @if ($remainingReviews->isNotEmpty())
                    <ul class="rco-review-grid">
                        @foreach ($remainingReviews as $review)
                            <li class="rco-review-card">
                                <x-capell-theme-business::review
                                    :review="$review"
                                />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>
@endif
