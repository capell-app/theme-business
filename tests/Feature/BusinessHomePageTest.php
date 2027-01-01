<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Layout;
use Capell\Core\Models\Site;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\Frontend\Contracts\FrontendContextReader;
use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Contracts\Extenders\WidgetContentExtender;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\CapellLayoutManager;
use Capell\Tests\Support\RenderedHtml;
use Capell\ThemeBusiness\BusinessThemeServiceProvider;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;
use Capell\ThemeBusiness\Filament\Extenders\BusinessWidgetContentExtender;
use Capell\ThemeBusiness\Support\Demo\BusinessDemoContent;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;

/*
 * What a worried visitor needs from a trade's home page: who, where and how fast; proof; what it costs; what happens
 * next; one clear way to get in touch. Every word is the owner's, so a field left empty is not drawn.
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
    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

/** @param  array<string, mixed>  $meta */
function businessSection(string $section, array $meta): string
{
    return Blade::render('@include($section)', [
        'section' => 'capell-theme-business::widget.' . $section,
        'widget' => (new Widget)->forceFill(['meta' => $meta]),
    ]);
}

/** @param  array<string, mixed>  $navigation */
function businessHeader(array $navigation): string
{
    $reader = Mockery::mock(FrontendContextReader::class)->shouldIgnoreMissing();
    $reader->shouldReceive('layout')->andReturn((new Layout)->forceFill(['containers' => ['header' => ['meta' => ['navigation' => $navigation], 'widgets' => []]]]));
    app()->instance(FrontendContextReader::class, $reader);

    return Blade::render('<x-capell-theme-business::business-header />');
}

/** @return array<string, list<string>> each field of a section by name, with the fields of its rows */
function businessEditorFields(mixed $components): array
{
    $fields = [];

    foreach (is_array($components) ? $components : [] as $component) {
        if ($component instanceof Field) {
            $fields[$component->getName()] = $component instanceof Repeater ? array_keys(businessEditorFields($component->getDefaultChildComponents())) : [];
        } elseif ($component instanceof Component) {
            $fields = [...$fields, ...businessEditorFields($component->getDefaultChildComponents())];
        }
    }

    return $fields;
}

/**
 * Draws the strip where it stands among the other sections of a page.
 *
 * @param  list<array{WidgetComponentEnum, array<string, mixed>}>  $sections  in the order of the page
 * @param  array<string, mixed>  $navigation
 */
function businessStripAmong(array $sections, array $navigation = [], int $draw = 0): string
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
    app()->instance(FrontendContextReader::class, $reader);
    // A test draws several pages, and the facade remembers the first reader.
    Frontend::clearResolvedInstances();

    return Blade::render('@include($section)', [
        'section' => 'capell-theme-business::widget.emergency-availability-banner',
        'widget' => CapellLayoutManager::getStoredContainerWidget('main', 'section-' . $draw),
        'containerKey' => 'main',
        'occurrence' => 1,
    ]);
}

function businessSiteInZone(?string $timezone): void
{
    $reader = Mockery::mock(FrontendContextReader::class)->shouldIgnoreMissing();
    $reader->shouldReceive('site')->andReturn((new Site)->forceFill(['admin' => ['timezone' => $timezone]]));
    app()->instance(FrontendContextReader::class, $reader);
}

it('never claims to be open without opening hours', function (): void {
    expect(trim(businessSection('emergency-availability-banner', ['state' => 'open'])))->toBe('')
        ->and(businessSection('emergency-availability-banner', ['priceFact' => 'Fixed price']))
        ->toContain('Fixed price')
        ->not->toContain('Open now')
        ->not->toContain('data-opening-hours');
});

it('says open or closed by the hours and the time zone of the site', function (): void {
    businessSiteInZone('America/New_York');
    $strip = ['hours' => [['days' => ['mon'], 'opens' => '9:00', 'closes' => '17:00']], 'outOfHoursText' => 'Emergencies answered all night'];

    // 15:00 in London is 10:00 in New York, 11:00 in London is 06:00 there.
    Date::setTestNow('2026-01-05T15:00:00Z');
    expect(businessSection('emergency-availability-banner', $strip))
        ->toContain('data-availability-state="open"', 'Open now', 'Today 9:00 to 17:00')
        ->toContain('America\/New_York')
        ->not->toContain('data-opening-text >Emergencies');

    Date::setTestNow('2026-01-05T11:00:00Z');
    expect(new RenderedHtml(businessSection('emergency-availability-banner', $strip))->element('//*[@data-opening-text]')->textContent)
        ->toBe('Emergencies answered all night');
    Date::setTestNow();
});

it('shows the hours but never open or closed on a site without a time zone', function (): void {
    config()->set('app.timezone', 'Europe/Berlin');
    businessSiteInZone(null);
    Date::setTestNow('2026-01-05T15:00:00Z');

    $strip = businessSection('emergency-availability-banner', ['hours' => [['days' => ['mon', 'tue'], 'opens' => '9:00', 'closes' => '17:00']], 'closedDates' => [['date' => '2026-01-05']], 'outOfHoursText' => 'Emergencies answered all night']);

    expect($strip)->toContain('Opening hours', 'Mon–Tue 9:00–17:00')
        ->not->toContain('Open now')
        ->not->toContain('Closed')
        ->not->toContain('Emergencies')
        ->not->toContain('rco-availability-dot')
        // The script would work out "open now" from this.
        ->not->toContain('data-opening-hours');
    Date::setTestNow();
});

it('says closed today on a date the owner named, and gives the date to the browser', function (): void {
    businessSiteInZone('Europe/London');
    Date::setTestNow('2026-12-25T10:00:00Z');

    $strip = new RenderedHtml(businessSection('emergency-availability-banner', ['hours' => [['days' => ['fri', 'sat'], 'opens' => '9:00', 'closes' => '17:00']], 'closedDates' => [['date' => '2026-12-25']]]));
    $item = $strip->element('//li[@data-opening-hours]');

    expect($strip->element('//*[@data-opening-state]')->textContent)->toBe('Closed today')
        ->and($strip->element('//*[@data-opening-text]')->textContent)->toBe('Opens tomorrow at 9:00')
        ->and($item->getAttribute('data-availability-state'))->toBe('closed')
        ->and(data_get(json_decode($item->getAttribute('data-opening-hours'), true), 'closedDates'))->toBe(['2026-12-25']);
    Date::setTestNow();
});

it('hides open or closed until the script has worked it out', function (): void {
    businessSiteInZone('Europe/London');
    $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-business.css');

    // The server never says that it is ready: only the script does.
    expect(businessSection('emergency-availability-banner', ['hours' => [['days' => ['mon'], 'opens' => '9:00', 'closes' => '17:00']]]))
        ->toContain('data-opening-hours')->not->toContain('data-opening-ready')
        ->and($css)->toMatch('/\.rco-availability-item\[data-opening-hours\]:not\(\[data-opening-ready\]\)\s*\{\s*visibility: hidden;/');
});

it('shows a telephone number in the strip only when the page has it nowhere else', function (): void {
    $strip = [WidgetComponentEnum::EmergencyAvailabilityBanner, ['state' => 'open', 'phoneNumber' => '0808 157 0192']];
    $call = 'href="tel:0808 157 0192"';
    $hero = static fn (array $meta): array => [WidgetComponentEnum::Hero, ['heading' => 'Plumbers', ...$meta]];
    $quote = static fn (array $meta): array => [WidgetComponentEnum::QuotePathStepper, $meta];

    expect(businessSection('emergency-availability-banner', $strip[1]))->toContain($call)
        ->and(businessStripAmong([$strip, $hero([])]))->toContain($call)
        ->and(businessStripAmong([$strip, $hero(['phoneNumber' => '01632 960001', 'heading' => ''])]))->toContain($call)
        ->and(businessStripAmong([$strip, $quote(['phoneNumber' => '01632 960001'])]))->toContain($call)
        ->and(businessStripAmong([$strip], ['phoneNumber' => '01632 960001']))->toContain($call)
        ->and(trim(businessStripAmong([$strip, $hero(['phoneNumber' => '01632 960001'])])))->toBe('')
        ->and(trim(businessStripAmong([$strip, $quote(['phoneNumber' => '0808-1570192'])])))->toBe('')
        ->and(trim(businessStripAmong([$strip], ['phoneNumber' => '0808 1570192'])))->toBe('')
        // Two strips with one number: the first one shows it.
        ->and(businessStripAmong([$strip, $strip]))->toContain($call)
        ->and(trim(businessStripAmong([$strip, $strip], draw: 1)))->toBe('');
    CapellLayoutManager::clearContainerWidgets();
});

it('draws a quote section for steps or for any one way to get in touch', function (array $meta, string $shown): void {
    expect(businessSection('quote-path-stepper', $meta))->toContain($shown)
        ->and(businessSection('quote-path-stepper', ['variant' => 'band', ...$meta]))->toContain($shown);
})->with([
    'telephone' => [['phoneNumber' => '0808 157 0192'], 'href="tel:0808 157 0192"'],
    'email' => [['emailAddress' => 'quotes@example.com'], 'href="mailto:quotes@example.com"'],
    'link' => [['quoteUrl' => '/quote', 'quoteLabel' => 'Ask us'], 'href="/quote"'],
    'heading kept' => [['heading' => 'Talk to us', 'phoneNumber' => '0808 157 0192'], 'Talk to us'],
]);

it('draws a job with one picture as that picture, without a handle', function (string $field, string $tag): void {
    $jobs = new RenderedHtml(businessSection('before-after-comparison', ['jobs' => [['title' => 'New boiler', $field => '/boiler.jpg'], ['title' => 'No pictures']]]));

    expect($jobs->count('//figure'))->toBe(1)
        ->and($jobs->count('//figure//img'))->toBe(1)
        ->and($jobs->count('//*[@role="slider" or @data-compare-slider]'))->toBe(0)
        ->and(trim($jobs->element('//*[contains(@class, "rco-before-after-tag")]')->textContent))->toBe($tag)
        ->and($jobs->element('//figcaption')->textContent)->toContain('New boiler');
})->with([['beforeImage', 'Before'], ['afterImage', 'After']]);

it('draws a price without a job name as far as it goes', function (string $variant): void {
    $html = businessSection('pricing-guide-table', ['variant' => $variant, 'listUrl' => '/prices', 'businessName' => 'Riverside', 'rows' => [['price' => 'from £90'], ['job' => 'Rewire', 'price' => '£2,000'], ['job' => '', 'price' => '']]]);
    $prices = new RenderedHtml($html);

    expect($html)->toContain('from £90')
        ->and($prices->count('//h3[not(normalize-space())]'))->toBe(0)
        ->and($prices->count('//a[not(normalize-space())]'))->toBe(0)
        // A search engine gets no service without a name.
        ->and($prices->count('//script[@type="application/ld+json"]'))->toBe(1);
})->with(['services', 'default', 'business-only']);

it('draws only the promises that the owner filled in', function (): void {
    $strip = new RenderedHtml(businessSection('emergency-availability-banner', ['priceFact' => 'Fixed price', 'priceFactDetail' => 'Agreed before work starts', 'guaranteeFactDetail' => 'A line without a promise', 'insuranceFact' => '  ']));

    expect($strip->count('//li'))->toBe(1)
        ->and($strip->element('//li')->textContent)->toContain('Fixed price')->toContain('Agreed before work starts');
});

it('links the review score in the hero to the reviews, and shows no stars without a rating', function (): void {
    $hero = ['heading' => 'Plumbers in Riverside', 'ratingValue' => 4.8, 'reviewCount' => 212, 'reviewsUrl' => '/reviews'];
    $page = new RenderedHtml(businessSection('hero-opening', $hero));

    expect($page->element('//a[@href="/reviews"]')->textContent)->toContain('4.8')->toContain('212')
        ->and(businessSection('hero-opening', Arr::except($hero, 'ratingValue')))->not->toContain('rco-stars')->not->toContain('212');
});

it('gives the telephone number once in the header, once in the hero and once at the end', function (): void {
    $content = new BusinessDemoContent;
    $navigation = data_get(collect($content->definitions('business', 'Business', 'https://business.test'))->firstWhere('surface', 'homepage')?->renderData, 'navigation');
    $header = businessHeader(is_array($navigation) ? $navigation : []);
    $body = '';

    foreach ($content->sectionCopy('homepage') as $section) {
        $type = Arr::string($section, 'type');
        $body .= businessSection($type === 'hero' ? 'hero-opening' : $type, $section);
    }

    expect(substr_count($body, 'href="tel:'))->toBe(2)
        ->and(strpos($body, 'href="tel:'))->toBeLessThan((int) strpos($body, 'emergency-availability-banner'))
        ->and(strrpos($body, 'href="tel:'))->toBeGreaterThan((int) strpos($body, 'common-questions'))
        ->and(substr_count($header, 'href="tel:'))->toBe(1);
});

it('opens a menu item with pages under it as one disclosure, and drops unsafe addresses', function (): void {
    $header = new RenderedHtml(businessHeader(['brand' => 'Riverside', 'items' => [
        ['label' => 'Services', 'url' => '/services', 'children' => [['label' => 'Prices', 'url' => '/prices'], ['label' => 'Bad', 'url' => 'javascript:alert(1)']]],
        ['label' => 'Reviews', 'url' => '/reviews', 'children' => []],
    ]]));

    foreach (['capell-submenu', 'capell-mobile-nav__group'] as $menu) {
        $path = '//details[@class="' . $menu . '"]';

        expect($header->count($path))->toBe(1)
            // Its name is the link to its own page. The arrow beside it opens the list, and says so to a screen reader.
            ->and(trim($header->element($path . '/preceding-sibling::a[@href="/services"]')->textContent))->toBe('Services')
            ->and(trim($header->element($path . '/summary')->textContent))->toBe('')
            ->and($header->element($path . '/summary')->getAttribute('aria-label'))->toBe('More under Services')
            ->and($header->count($path . '//a[@href="/prices"]'))->toBe(1)
            ->and($header->count($path . '//a[@href="/services"]'))->toBe(0)
            ->and($header->count($path . '//a[contains(@href, "javascript")]'))->toBe(0);
    }
});

it('prints nothing for a section that nobody has filled in', function (string $view): void {
    expect(trim(businessSection($view, [])))->toBe('')
        ->and(trim(businessSection($view, ['heading' => '', 'rows' => [[]], 'jobs' => [[]], 'reviews' => [[]], 'members' => [[]], 'areas' => [[]], 'badges' => [[]], 'steps' => [[]], 'questions' => [['question' => 'No answer yet']]])))->toBe('');
})->with(['hero-opening', 'emergency-availability-banner', 'pricing-guide-table', 'review-proof-wall', 'before-after-comparison', 'service-area-map-grid', 'team-on-the-road-cards', 'accreditation-insurance-strips', 'quote-path-stepper', 'common-questions']);

it('leads each service with a guide price to the price list', function (): void {
    $prices = new RenderedHtml(businessSection('pricing-guide-table', ['variant' => 'services', 'listUrl' => '/prices#boilers', 'rows' => [['job' => 'Boiler service', 'price' => 'from £90'], ['job' => 'Rewire', 'price' => '']]]));

    expect($prices->count('//li//a[@href="/prices#boilers"]'))->toBe(2)
        ->and($prices->element('//li[1]')->textContent)->toContain('Boiler service')->toContain('from £90')
        ->and(businessSection('pricing-guide-table', ['variant' => 'services', 'listUrl' => 'javascript:alert(1)', 'rows' => [['job' => 'Boiler service']]]))->not->toContain('javascript:');
});

it('answers each question in a native disclosure', function (): void {
    $questions = new RenderedHtml(businessSection('common-questions', ['questions' => [['question' => 'Is there a <b>call-out</b> charge?', 'answer' => 'Not during opening hours.'], ['question' => 'Unanswered']]]));

    expect($questions->count('//details[not(@open)]'))->toBe(1)
        ->and($questions->element('//details/summary')->textContent)->toContain('Is there a <b>call-out</b> charge?')
        ->and($questions->element('//details')->textContent)->toContain('Not during opening hours.');
});

it('has a field in the editor for everything the demo stores, so saving a section loses nothing', function (): void {
    // Not words of the section: its kind, the firm's name for search engines, and a seeded picture's address.
    $internal = ['type', 'businessName', 'mediaUrl', 'mediaAlt', 'aggregateRating'];
    $extender = collect(app()->tagged(WidgetContentExtender::TAG))->first(static fn (object $extender): bool => $extender instanceof BusinessWidgetContentExtender);
    $components = ['hero' => WidgetComponentEnum::Hero];

    foreach (WidgetComponentEnum::cases() as $case) {
        $components[substr($case->value, strlen('capell.widget.business.'))] = $case;
    }

    assert($extender instanceof BusinessWidgetContentExtender);
    $checked = [];

    foreach (['homepage', 'directory', 'detail', 'contact'] as $surface) {
        foreach ((new BusinessDemoContent)->sectionCopy($surface) as $section) {
            $type = Arr::string($section, 'type');

            if ($type === 'opening-hours') {
                continue; // Foundation's section, with Foundation's fields.
            }

            $own = businessEditorFields($extender->contentComponents(Schema::make(), $components[$type]->value));
            $checked[$type] = true;

            foreach (array_diff_key($section, array_flip($internal)) as $key => $value) {
                expect($own)->toHaveKey('meta.' . $key, message: $type);

                foreach (is_array($value) ? $value : [] as $row) {
                    expect(array_diff(array_keys(is_array($row) ? $row : []), $own['meta.' . $key]))->toBe([], $type . ' loses words in ' . $key);
                }
            }
        }
    }

    expect($checked)->toHaveCount(count(WidgetComponentEnum::cases()))
        ->and($extender->contentComponents(Schema::make(), 'capell.widget.other.hero'))->toBe([]);
});

it('says the same things in English and German', function (string $file): void {
    $lines = static fn (string $locale): array => array_keys(Arr::dot(require dirname(__DIR__, 2) . '/resources/lang/' . $locale . '/' . $file . '.php'));

    expect($lines('de'))->toBe($lines('en'));
})->with(['sections', 'widget_form', 'widget_picker']);
