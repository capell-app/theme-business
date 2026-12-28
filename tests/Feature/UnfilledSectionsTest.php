<?php

declare(strict_types=1);

use Capell\Tests\Support\UnfilledThemeSections;
use Capell\ThemeBusiness\BusinessThemeServiceProvider;
use Dom\HTMLDocument;

require_once __DIR__ . '/../../../../tests/Packages/Support/ThemeLayoutNativeSupport.php';

/*
 * A section an owner places but does not fill must not publish a promise, a
 * claim or a price in the owner's name. Made-up content lives in the demo seed.
 */
$unfilled = UnfilledThemeSections::for(dirname(__DIR__, 2));

beforeEach(function (): void {
    layoutNativeBootTheme(BusinessThemeServiceProvider::THEME_KEY);
});

/** @param  array<string, mixed>  $meta */
function unfilledBusinessSection(string $view, array $meta): HTMLDocument
{
    return HTMLDocument::createFromString(
        '<!doctype html><body>' . UnfilledThemeSections::for(dirname(__DIR__, 2))->render('widget.' . $view, $meta),
        LIBXML_NOERROR,
    );
}

it('publishes nothing when the section is unfilled', function (string $view) use ($unfilled): void {
    $unfilled->assertUnfilledOutput($view);
})->with($unfilled->views());

it('adds no sentence of its own to a section the owner filled in', function (string $view, array $meta): void {
    $document = unfilledBusinessSection($view, $meta);

    expect($document->querySelector('section'))->not->toBeNull()
        ->and($document->querySelector('.rco-section-summary'))->toBeNull()
        ->and($document->querySelector('.rco-availability-response'))->toBeNull();
})->with([
    'availability' => ['emergency-availability-banner', ['state' => 'after-hours']],
    'service areas' => ['service-area-map-grid', ['areas' => [['name' => 'Fowey']]]],
    'before and after' => ['before-after-comparison', ['jobs' => [['title' => 'Kiln', 'beforeImage' => '/a.jpg', 'afterImage' => '/b.jpg']]]],
    'quote path' => ['quote-path-stepper', ['steps' => [['title' => 'Write to us']]]],
    'reviews' => ['review-proof-wall', ['reviews' => [['author' => 'Mo', 'quote' => 'Lovely mug']]]],
    'prices' => ['pricing-guide-table', ['rows' => [['job' => 'Mug', 'price' => '£18']]]],
    'team' => ['team-on-the-road-cards', ['members' => [['name' => 'Mo']]]],
]);

it('shows stars only for a rating the owner gave', function (string $variant): void {
    $unrated = unfilledBusinessSection('review-proof-wall', ['variant' => $variant, 'reviews' => [['author' => 'Mo', 'quote' => 'Lovely mug']]]);
    $rated = unfilledBusinessSection('review-proof-wall', ['variant' => $variant, 'reviews' => [['author' => 'Mo', 'quote' => 'Lovely mug', 'rating' => 4]]]);

    expect($unrated->body?->textContent)->toContain('Lovely mug')->not->toContain('★')
        ->and($unrated->querySelector('.rco-review-rating'))->toBeNull()
        ->and(trim((string) $rated->querySelector('.rco-review-rating')?->textContent))->toBe('★★★★');
})->with(['default', 'featured']);

it('offers only the ways to get in touch the owner filled in', function (array $meta, array $expected): void {
    $document = unfilledBusinessSection('quote-path-stepper', ['steps' => [['title' => 'Write to us']], ...$meta]);
    $links = [];

    foreach ($document->querySelectorAll('a') as $link) {
        $links[] = $link->getAttribute('href');
    }

    expect($links)->toBe($expected)
        ->and($document->querySelector('.rco-quote-path-card') === null)->toBe($expected === []);
})->with([
    'none' => [[], []],
    'telephone' => [['phoneNumber' => '01726 555 010'], ['tel:01726 555 010']],
    'email' => [['emailAddress' => 'hello@tideway.test'], ['mailto:hello@tideway.test']],
]);
