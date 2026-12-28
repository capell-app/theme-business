<?php

declare(strict_types=1);

use Capell\ThemeBusiness\Support\Demo\BusinessDemoContent;
use Capell\ThemeBusiness\Support\Demo\BusinessDemoServices;
use Illuminate\Support\Str;

/**
 * Asserts BusinessDemoContent's per-surface section ordering/types are
 * stable and every surface uses one consistent fictional brand — the same
 * consistency guarantee `PlatformDemoContentCopyPreservationTest` checks
 * for the pre-existing Platform conversion, adapted here for a
 * brand-new theme (no pre-conversion literals to preserve, so this test
 * locks in the current shape instead of a historical one).
 */
it('keeps sectionCopy() ordering and types stable for the homepage surface', function (): void {
    $content = new BusinessDemoContent;

    expect(array_column($content->sectionCopy('homepage'), 'type'))->toBe([
        'hero',
        'emergency-availability-banner',
        'pricing-guide-table',
        'review-proof-wall',
        'before-after-comparison',
        'quote-path-stepper',
        'service-area-map-grid',
        'team-on-the-road-cards',
        'accreditation-insurance-strips',
        'common-questions',
        'quote-path-stepper',
    ]);
});

it('keeps sectionCopy() ordering and types stable for every other surface', function (): void {
    $content = new BusinessDemoContent;

    expect(array_column($content->sectionCopy('directory'), 'type'))->toBe([
        'hero', 'pricing-guide-table', 'service-area-map-grid', 'review-proof-wall', 'accreditation-insurance-strips', 'quote-path-stepper',
    ]);

    expect(array_column($content->sectionCopy('detail'), 'type'))->toBe([
        'hero', 'review-proof-wall', 'team-on-the-road-cards', 'pricing-guide-table', 'quote-path-stepper',
    ]);

    expect(array_column($content->sectionCopy('contact'), 'type'))->toBe([
        'hero', 'quote-path-stepper', 'opening-hours', 'accreditation-insurance-strips',
    ]);

    expect(array_column($content->sectionCopy('empty'), 'type'))->toBe([
        'hero', 'service-area-map-grid',
    ]);

    expect(array_column($content->sectionCopy('not-found'), 'type'))->toBe([
        'emergency-availability-banner', 'pricing-guide-table', 'quote-path-stepper',
    ]);

    expect(array_column($content->sectionCopy('cta'), 'type'))->toBe([
        'hero', 'quote-path-stepper', 'review-proof-wall', 'quote-path-stepper',
    ]);

    expect($content->sectionCopy('unknown-surface'))->toBe([]);
});

it('uses one consistent fictional brand name across every surface', function (): void {
    $content = new BusinessDemoContent;

    $definitions = $content->definitions('business', 'Business', 'https://business.test');

    $brandNames = collect($definitions)
        ->map(fn ($definition) => data_get($definition->renderData, 'navigation.brandName'))
        ->unique()
        ->values()
        ->all();

    expect($brandNames)->toBe(['Rapid Response Plumbing & Electrical']);
});

it('works "open now" out from opening hours, and never repeats the phone number in the strip', function (): void {
    $content = new BusinessDemoContent;

    foreach (['homepage', 'not-found'] as $surface) {
        $strip = collect($content->sectionCopy($surface))->firstWhere('type', 'emergency-availability-banner');

        expect($strip)->toBeArray()->toHaveKey('hours')->not->toHaveKeys(['state', 'phoneNumber']);
    }
});

it('links only to pages and sections that the demo has', function (): void {
    $content = new BusinessDemoContent;
    $sections = [];
    $written = [];

    foreach ($content->definitions('business', 'Business', 'https://business.test') as $definition) {
        $sections[$definition->slug] = array_column($content->sectionCopy($definition->surface), 'type');
        $written[] = [$definition->renderData, $content->sectionCopy($definition->surface)];
    }

    $links = [];
    array_walk_recursive($written, static function (mixed $value) use (&$links): void {
        if (is_string($value) && str_starts_with($value, '/') && ! str_starts_with($value, '/vendor/')) {
            $links[] = $value;
        }
    });

    expect(count($links))->toBeGreaterThan(20);

    foreach (array_unique($links) as $link) {
        $path = Str::before(ltrim($link, '/'), '#');
        $section = parse_url($link, PHP_URL_FRAGMENT);

        // Bug caught: "/#review-proof-wall" opened the site's own home page, not the demo's.
        expect($sections)->toHaveKey($path, message: $link . ' leaves the demo');

        if (is_string($section)) {
            expect($sections[$path])->toContain($section);
        }
    }
});

it('reads naturally: no words left over from a search and replace, and one note for what is made up', function (): void {
    $content = new BusinessDemoContent;
    $words = [];
    $surfaces = [];
    $written = [];

    foreach ($content->definitions('business', 'Business', 'https://business.test') as $definition) {
        $surfaces[$definition->surface] = $content->sectionCopy($definition->surface);
        $written[] = [$definition->title, $definition->renderData, $surfaces[$definition->surface]];
    }

    array_walk_recursive($written, static function (mixed $value) use (&$words): void {
        $words[] = is_string($value) ? $value : '';
    });
    $text = implode("\n", $words);

    // "Emergency business (assessment)" and "after-hours business rota" once stood for "call-out".
    expect($text)->not->toMatch('/(emergency|after-hours|electrical|local) business(es)?\b/i')
        ->not->toMatch('/\bExample [A-Z]/')
        ->not->toMatch('/Gas Safe Register|NICEIC|Which\?|City & Guilds|18th Edition/');

    foreach ($surfaces as $sections) {
        foreach (collect($sections)->where('type', 'accreditation-insurance-strips') as $strip) {
            expect($strip['note'] ?? '')->toMatch('/made up|placeholders/');
        }
    }
});

it('gives each job on the home page a real picture and a page of its own, and every page a way to ask', function (): void {
    $content = new BusinessDemoContent;
    $definitions = collect($content->definitions('business', 'Business', 'https://business.test'))->keyBy('slug');
    /** @var array{assets: list<array<string, mixed>>} $assets */
    $assets = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/demo-assets.json'), true, flags: JSON_THROW_ON_ERROR);
    $photographs = collect($assets['assets'])->where('provenance.kind', 'photograph')->pluck('id')->all();
    $tiles = data_get(collect($content->sectionCopy('homepage'))->firstWhere('type', 'pricing-guide-table'), 'rows');

    expect($tiles)->toHaveCount(count(BusinessDemoServices::ALL))
        ->and($photographs)->toHaveCount(count($assets['assets']));

    foreach (BusinessDemoServices::ALL as $key => $service) {
        expect(data_get($tiles, '*.url'))->toContain(BusinessDemoServices::url($key))
            ->and($definitions->get(ltrim(BusinessDemoServices::url($key), '/'))?->content)->toContain('<h2>')
            ->and($photographs)->toContain('pool/local-services/' . $service['picture']);
    }

    expect(array_filter((array) data_get($tiles, '*.picture')))->toHaveCount(count(BusinessDemoServices::ALL));

    // "Nobody is free" has the button in its opening; every other page ends or stands on a way to ask.
    foreach ($definitions as $definition) {
        $asks = collect($content->sectionCopy($definition->surface))->whereIn('variant', ['band', 'form'])->isNotEmpty();

        expect($asks)->toBe($definition->surface !== 'empty', $definition->slug);
    }
});

it('shows one tap before and after, both real photographs', function (): void {
    $proof = collect((new BusinessDemoContent)->sectionCopy('homepage'))->firstWhere('type', 'before-after-comparison');

    expect(data_get($proof, 'summary'))
        ->not->toContain('real jobs')
        ->and(data_get($proof, 'jobs'))->toHaveCount(1)
        ->and(data_get($proof, 'jobs.0.beforeImage'))->toBe('/vendor/capell-theme-foundation/demo-media/local-services/detail-1.webp')
        ->and(data_get($proof, 'jobs.0.afterImage'))->toBe('/vendor/capell-theme-foundation/demo-media/local-services/proof-1.webp');
});

it('gives the address of the licence with the credit, and one answer about Sundays', function (): void {
    $content = new BusinessDemoContent;
    $definitions = $content->definitions('business', 'Business', 'https://business.test');
    $footer = data_get($definitions[0]->containers, 'footer.meta.footer');
    $hours = collect($content->sectionCopy('contact'))->firstWhere('type', 'opening-hours');

    expect(data_get($footer, 'legal'))->toContain('Kevin L Neff', 'Tony Webster', 'https://creativecommons.org/licenses/by/2.0/')
        ->and(collect((array) data_get($footer, 'hours'))->pluck('days')->flatten())->not->toContain('sun')
        ->and(collect((array) data_get($hours, 'rows'))->firstWhere('day', 'Sunday'))->toBe(['day' => 'Sunday', 'hours' => 'Closed']);
});
