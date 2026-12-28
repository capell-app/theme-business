<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Support;

use Illuminate\Support\Number;

/** An average rating out of five and how many reviews it comes from, as the owner entered them. */
final readonly class ReviewScore
{
    private function __construct(public ?float $rating, public int $count) {}

    public static function from(mixed $rating, mixed $count = null): self
    {
        $value = is_numeric($rating) ? (float) $rating : 0.0;

        return new self(
            $value > 0 && $value <= 5 ? $value : null,
            is_numeric($count) ? max(0, (int) $count) : 0,
        );
    }

    /** How much of the five stars is filled. */
    public function percent(): int
    {
        return (int) round(($this->rating ?? 0) * 20);
    }

    public function text(): string
    {
        if ($this->rating === null) {
            return '';
        }

        $locale = app()->getLocale();
        $rating = (string) Number::format($this->rating, maxPrecision: 1, locale: $locale);

        return $this->count === 0
            ? (string) __('capell-theme-business::sections.reviews.rating_aria_label', ['rating' => $rating])
            : trans_choice('capell-theme-business::sections.reviews.score', $this->count, [
                'rating' => $rating,
                'count' => (string) Number::format($this->count, locale: $locale),
            ]);
    }
}
