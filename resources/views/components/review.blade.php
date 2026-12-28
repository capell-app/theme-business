@props(['review'])

<figure {{ $attributes->class(['rco-review']) }}>
    @if (is_numeric(data_get($review, 'rating')) && (int) data_get($review, 'rating') > 0)
        <span
            class="rco-review-rating"
            role="img"
            aria-label="{{ __('capell-theme-business::sections.reviews.rating_aria_label', ['rating' => data_get($review, 'rating')]) }}"
            >{{ str_repeat('★', min(5, (int) data_get($review, 'rating'))) }}</span
        >
    @endif

    <blockquote class="rco-review-quote">
        &ldquo;{{ data_get($review, 'quote') }}&rdquo;
    </blockquote>

    @if (filled(data_get($review, 'author')) || filled(data_get($review, 'job')))
        <figcaption class="rco-review-author">
            {{ collect([data_get($review, 'author'), data_get($review, 'job')])->filter()->implode(', ') }}
        </figcaption>
    @endif
</figure>
