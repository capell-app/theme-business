<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Layout;
use Capell\Core\Models\Site;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Contracts\OptionalExtensionAvailability;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\Frontend\Contracts\FrontendContextReader;
use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\CapellLayoutManager;
use Capell\Tests\Support\RenderedHtml;
use Capell\ThemeBusiness\BusinessThemeServiceProvider;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;
use Capell\ThemeBusiness\Support\WidgetContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;

/*
 * From a job to its page, and from any page to the phone or the form. Everything shown is the owner's own.
 */

beforeEach(function (): void {
    CapellCore::forcePackageInstalled(FoundationThemeServiceProvider::$packageName);
    CapellCore::forcePackageInstalled(BusinessThemeServiceProvider::$packageName);
    View::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/views');
    Lang::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/lang');
    $provider = new BusinessThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));
});

afterEach(function (): void {
    CapellLayoutManager::clearContainerWidgets();
    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

/** @param  array<string, mixed>  $meta */
function businessPart(string $section, array $meta): RenderedHtml
{
    $view = $section === 'hero' ? '<x-capell-theme-business::hero-opening :widget="$widget" />' : '@include($section)';

    return new RenderedHtml('<div>' . Blade::render($view, [
        'section' => 'capell-theme-business::widget.' . $section,
        'widget' => (new Widget)->forceFill(['meta' => $meta]),
    ]) . '</div>');
}

/**
 * The bar as it stands on a page with these sections.
 *
 * @param  list<array{WidgetComponentEnum, array<string, mixed>}>  $sections
 * @param  array<string, mixed>  $navigation
 * @param  array<string, mixed>  $siteMeta
 * @param  array<string, mixed>|null  $contactPage
 */
function businessContactBar(array $sections = [], array $navigation = [], array $siteMeta = [], ?array $contactPage = null, string $path = '/boilers'): string
{
    $placed = [];
    CapellLayoutManager::clearContainerWidgets();

    foreach ($sections as $index => [$component, $meta]) {
        $widget = (new Widget)->forceFill(['key' => 'section-' . $index, 'component' => $component->value, 'meta' => ['component' => $component->value, ...$meta]]);
        $placed[] = ['widget_key' => $widget->key, 'occurrence' => 1];
        CapellLayoutManager::storeContainerWidget('main', $widget->key, $widget);
    }

    $reader = Mockery::mock(FrontendContextReader::class)->shouldIgnoreMissing();
    $reader->shouldReceive('layout')->andReturn((new Layout)->forceFill(['containers' => ['header' => ['meta' => ['navigation' => $navigation], 'widgets' => []], 'main' => ['widgets' => $placed]]]));
    $reader->shouldReceive('site')->andReturn((new Site)->forceFill(['meta' => $siteMeta]));
    $reader->shouldReceive('getFrontendData')->with('foundation.footer.contact_page')->andReturn($contactPage);
    app()->instance(FrontendContextReader::class, $reader);
    Frontend::clearResolvedInstances();
    app()->instance('request', Request::create('https://business.test' . $path));

    return trim(Blade::render('<x-capell-theme-business::contact-bar />'));
}

it('leads each job to its own page, with its picture and price', function (): void {
    $tiles = businessPart('pricing-guide-table', ['variant' => 'tiles', 'listUrl' => '/prices', 'rows' => [
        ['job' => 'Boiler service', 'price' => 'from £90', 'notes' => 'About an hour', 'picture' => '/boiler.webp', 'pictureAlt' => 'A radiator valve', 'url' => '/boilers'],
        ['job' => 'Rewire', 'price' => ''],
        ['job' => 'Lights', 'url' => 'javascript:alert(1)'],
    ]]);

    expect($tiles->count('//li'))->toBe(3)
        ->and($tiles->count('//li[1]//h3/a[@href="/boilers"]'))->toBe(1)
        ->and($tiles->count('//li[1]//img[contains(@src, "boiler.webp") and @alt="A radiator valve"]'))->toBe(1)
        ->and($tiles->element('//li[1]')->textContent)->toContain('from £90')->toContain('About an hour')
        // A job without a picture, a price or a page is its name: no empty frame, no dead link.
        ->and($tiles->count('//li[position() > 1]//*[self::img or self::a or self::p]'))->toBe(0)
        ->and($tiles->count('//a[@href="/prices"]'))->toBe(1);
});

it('shows the chosen form beside the steps, and the ways to get in touch without a form', function (): void {
    $meta = ['variant' => 'form', 'heading' => 'Ask for a price', 'form_handle' => 'quote', 'phoneNumber' => '01726 555 010', 'emailAddress' => 'hello@tideway.test', 'steps' => [['title' => 'Write to us']]];
    $core = CapellCore::partialMock();
    $core->shouldReceive('isPackageAvailable')->andReturnFalse()->byDefault();
    $without = businessPart('quote-path-stepper', $meta);

    expect($without->count('//*[contains(@class, "rco-quote-form")]'))->toBe(0)
        ->and($without->count('//a[@href="tel:01726 555 010"]'))->toBe(1)
        ->and($without->count('//a[@href="mailto:hello@tideway.test"]'))->toBe(1)
        ->and($without->element('//section')->textContent)->toContain('Ask for a price')->toContain('Write to us');

    $core->shouldReceive('isPackageAvailable')->with('capell-app/form-builder')->andReturnTrue();
    // The form is a way to get in touch, so a section with nothing else is drawn.
    $with = businessPart('quote-path-stepper', ['variant' => 'form', 'form_handle' => ' quote ']);

    expect(WidgetContent::form(' quote '))->toBe('quote')
        ->and($with->count('//*[contains(@class, "rco-quote-form")]'))->toBe(1)
        ->and(businessPart('quote-path-stepper', ['variant' => 'form'])->count('//section'))->toBe(0);
});

it('goes back to the page above, only with a safe link and words for it', function (array $meta, int $links): void {
    $hero = businessPart('hero', ['heading' => 'Boilers', ...$meta]);

    expect($hero->count('//a[contains(@class, "rco-back")]'))->toBe($links)->and($hero->element('//h1|//h2')->textContent)->toContain('Boilers');
})->with([
    'both' => [['backLabel' => 'Services', 'backUrl' => '/services'], 1],
    'no words' => [['backUrl' => '/services'], 0],
    'unsafe' => [['backLabel' => 'Services', 'backUrl' => 'javascript:alert(1)'], 0],
    'neither' => [[], 0],
]);

it('keeps the phone and the quote within reach, from what the site already says', function (): void {
    $hero = [WidgetComponentEnum::Hero, ['heading' => 'Boilers', 'phoneNumber' => '01726 555 010', 'primaryLabel' => 'Ask for a price', 'primaryUrl' => '/quote']];
    $contactPage = ['translation' => ['label' => 'Contact us'], 'pageUrl' => ['full_url' => 'https://business.test/contact']];
    $fromHeader = businessContactBar([$hero], ['phoneNumber' => '0808 157 0192', 'ctaLabel' => 'Get a quote', 'ctaUrl' => '/get-a-quote']);
    $fromPage = businessContactBar([$hero]);
    $fromSite = businessContactBar(siteMeta: ['phone' => '01726 555 099'], contactPage: $contactPage);

    expect($fromHeader)->toContain('href="tel:0808 157 0192"')->toContain('href="/get-a-quote"')->not->toContain('01726')
        ->and($fromPage)->toContain('href="tel:01726 555 010"')->toContain('href="/quote"')->toContain('Ask for a price')
        ->and($fromSite)->toContain('href="tel:01726 555 099"')->toContain('href="https://business.test/contact"')->toContain('Contact us');
});

it('draws no bar when the site gives no way to get in touch, and no link to the page it stands on', function (): void {
    $quote = [WidgetComponentEnum::QuotePathStepper, ['quoteUrl' => '/quote']];

    expect(businessContactBar())->toBe('')
        ->and(businessContactBar([$quote], path: '/quote'))->toBe('')
        ->and(businessContactBar([[WidgetComponentEnum::Hero, ['primaryLabel' => 'Go', 'primaryUrl' => 'javascript:alert(1)']]]))->toBe('')
        ->and(businessContactBar([$quote]))->toContain('href="/quote"')->not->toContain('tel:');
});

it('leaves the quote button out only on the very page it leads to', function (string $url, bool $shown): void {
    $bar = businessContactBar(navigation: ['phoneNumber' => '01726 555 010', 'ctaLabel' => 'Ask for a price', 'ctaUrl' => $url], path: '/quote');

    expect(str_contains($bar, 'Ask for a price'))->toBe($shown)->and($bar)->toContain('tel:01726 555 010');
})->with([
    'this page' => ['/quote', false],
    'this page with its host' => ['https://business.test/quote/', false],
    'a section of this page' => ['/quote#form', true],
    'the same path on another site' => ['https://bookings.test/quote', true],
    'another page' => ['/contact', true],
]);

it('gives the same form in two sections two sets of fields', function (): void {
    CapellCore::partialMock()->shouldReceive('isPackageAvailable')->andReturnTrue();
    $instances = array_map(static function (array $place): string {
        [$container, $key, $occurrence] = $place;
        $html = Blade::render('@include("capell-theme-business::widget.quote-path-stepper")', [
            'widget' => (new Widget)->forceFill(['key' => $key, 'meta' => ['variant' => 'form', 'form_handle' => 'quote']]),
            'containerKey' => $container,
            'occurrence' => $occurrence,
        ]);

        return preg_match('/quote-quote-[0-9a-f]{8}/', $html, $match) === 1 ? $match[0] : '';
    }, [['main', 'top', 1], ['main', 'end', 1], ['main', 'top', 2], ['aside', 'top', 1], ['main', 'top', 1]]);

    expect($instances)->not->toContain('')
        ->and(array_unique($instances))->toHaveCount(4)
        ->and($instances[4])->toBe($instances[0]);
});

it('leaves a quote link out of the bar when its own section leaves it out', function (): void {
    $availability = Mockery::mock(OptionalExtensionAvailability::class)->shouldIgnoreMissing();
    $availability->shouldReceive('packageAvailable')->andReturnFalse();
    app()->instance(OptionalExtensionAvailability::class, $availability);

    // Without Form Builder or Bookings the section shows the phone, not the link to a form page.
    $bar = businessContactBar([[WidgetComponentEnum::QuotePathStepper, ['quoteUrl' => '/quote-form', 'phoneNumber' => '01726 555 010']]]);

    expect($bar)->toContain('href="tel:01726 555 010"')->not->toContain('/quote-form');
});

it('ends each page with the phone, address, areas and hours that were filled in, and no others', function (): void {
    $draw = static function (array $footer, ?string $siteName = null): RenderedHtml {
        $reader = Mockery::mock(FrontendContextReader::class)->shouldIgnoreMissing();
        $reader->shouldReceive('layout')->andReturn((new Layout)->forceFill(['containers' => ['footer' => ['meta' => ['footer' => $footer], 'widgets' => []]]]));
        $reader->shouldReceive('site')->andReturn($siteName === null ? null : (new Site)->forceFill(['name' => $siteName]));
        app()->instance(FrontendContextReader::class, $reader);
        Frontend::clearResolvedInstances();

        return new RenderedHtml('<div>' . Blade::render('<x-capell-theme-business::business-footer />') . '</div>');
    };
    $footer = $draw([
        'brand' => 'Tideway',
        'columns' => [['title' => 'Work', 'links' => [['label' => 'Boilers', 'url' => '/boilers']]]],
        'phoneNumber' => '01726 555 010',
        'address' => "4 Quay Street\nFowey",
        'areas' => [['name' => 'Fowey'], ['name' => 'Par'], ['name' => '']],
        'hours' => [['days' => ['mon', 'tue'], 'opens' => '8:00', 'closes' => '17:00']],
    ]);
    $bare = $draw(['brand' => 'Tideway', 'columns' => [['title' => 'Work', 'links' => [['label' => 'Boilers', 'url' => '/boilers']]]]]);

    expect($footer->count('//footer//a[@href="tel:01726 555 010"]'))->toBe(1)
        ->and($footer->count('//*[contains(@class, "rco-address")]/span'))->toBe(2)
        ->and($footer->element('//footer')->textContent)->toContain('4 Quay Street')->toContain('Fowey, Par')->toContain('Mon–Tue')->toContain('8:00–17:00')->toContain('Closed')
        ->and($bare->count('//footer//*[self::address or self::dl]'))->toBe(0)
        // The last line is the year and the name, unless there is no name or the owner already wrote it.
        ->and(trim($bare->element('//*[contains(@class, "rco-footer-base")]')->textContent))->toBe('© ' . date('Y') . ' Tideway')
        ->and($draw(['summary' => 'Repairs'], 'Harbour Trades')->element('//footer')->textContent)->toContain('© ' . date('Y') . ' Harbour Trades')
        ->and($draw(['summary' => 'Repairs'])->count('//*[contains(@class, "rco-footer-base")]'))->toBe(0)
        ->and(mb_substr_count($draw(['brand' => 'Tideway', 'legal' => '© 2019 Tideway Ltd'])->element('//footer')->textContent, '©'))->toBe(1)
        ->and($bare->count('//footer//a[@href="/boilers"]'))->toBe(1);
});

it('lets a long address in the footer go onto the next line', function (): void {
    $address = 'quotes@rapidresponse-plumbing.example';
    $footer = ['brand' => 'Tideway', 'emailAddress' => $address, 'columns' => [['title' => 'Contact', 'links' => [['label' => $address, 'url' => 'mailto:' . $address]]]]];
    $reader = Mockery::mock(FrontendContextReader::class)->shouldIgnoreMissing();
    $reader->shouldReceive('layout')->andReturn((new Layout)->forceFill(['containers' => ['footer' => ['meta' => ['footer' => $footer], 'widgets' => []]]]));
    $reader->shouldReceive('site')->andReturnNull();
    app()->instance(FrontendContextReader::class, $reader);
    Frontend::clearResolvedInstances();
    $html = Blade::render('<x-capell-theme-business::business-footer />');

    // Catches: on a phone the address ran into the column beside it, or off the screen.
    expect(mb_substr_count($html, '>quotes@<wbr>rapidresponse-plumbing.<wbr>example</span'))->toBe(2)
        ->and(mb_substr_count($html, 'href="mailto:' . $address . '"'))->toBe(2);
});

it('still shows every word, link and picture of sections made before the tiles, the form and the bar', function (string $section, array $meta): void {
    $html = businessPart($section, $meta)->element('/html/body/div')->ownerDocument?->saveHTML();
    $written = array_diff_key($meta, ['variant' => 1]);

    array_walk_recursive($written, static function (mixed $value) use ($html): void {
        expect(html_entity_decode((string) $html))->toContain(is_scalar($value) ? (string) $value : '');
    });
})->with([
    'price list' => ['pricing-guide-table', ['variant' => 'services', 'heading' => 'What we fix', 'summary' => 'Guide prices', 'listUrl' => '/our-prices', 'rows' => [['job' => 'Burst pipe', 'price' => 'from £120', 'notes' => 'Made safe'], ['job' => 'Boiler', 'price' => 'from £90', 'notes' => 'Most makes']]]],
    'price table' => ['pricing-guide-table', ['heading' => 'Prices', 'rows' => [['job' => 'Burst pipe', 'price' => 'from £120', 'notes' => 'Made safe']]]],
    'two jobs' => ['before-after-comparison', ['heading' => 'Our work', 'jobs' => [['title' => 'Trap', 'summary' => 'Dry again', 'beforeImage' => '/a.jpg', 'afterImage' => '/b.jpg'], ['title' => 'Fuse box', 'summary' => 'Signed off', 'beforeImage' => '/c.jpg', 'afterImage' => '/d.jpg']]]],
    'steps in a row' => ['quote-path-stepper', ['variant' => 'horizontal', 'heading' => 'How it works', 'steps' => [['title' => 'Call us', 'summary' => 'Any time']], 'phoneNumber' => '01726 555 010']],
    'closing band' => ['quote-path-stepper', ['variant' => 'band', 'heading' => 'Get in touch', 'quoteLabel' => 'Ask', 'quoteUrl' => 'https://tideway.test/quote', 'phoneNumber' => '01726 555 010', 'emailAddress' => 'hello@tideway.test']],
    'opening' => ['hero', ['heading' => 'Plumbers in Fowey', 'summary' => 'With you today', 'primaryLabel' => 'Ask', 'primaryUrl' => '/quote', 'phoneNumber' => '01726 555 010', 'mediaUrl' => '/van.jpg', 'mediaAlt' => 'Our van']],
]);
