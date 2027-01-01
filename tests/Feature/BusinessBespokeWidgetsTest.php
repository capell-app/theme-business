<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Layout;
use Capell\Core\Models\Media;
use Capell\Core\Models\Page;
use Capell\Core\Models\PageUrl;
use Capell\Core\Models\Theme;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Actions\ResolveHeroHeadingLevelAction;
use Capell\FoundationTheme\Data\ThemeDemoInstallData;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageInstaller;
use Capell\Frontend\Contracts\FrontendContextReader;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\Creator\WidgetCreator;
use Capell\Tests\Support\RenderedHtml;
use Capell\ThemeBusiness\BusinessThemeServiceProvider;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;
use Capell\ThemeBusiness\Support\Demo\BusinessDemoContent;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

use function Pest\Laravel\get;

/*
|--------------------------------------------------------------------------
| Business bespoke widgets
|--------------------------------------------------------------------------
|
| Mirrors PlatformBespokeWidgetsTest's structure. Business renders through
| its owned header/footer chrome via BusinessThemeInterceptor's
| header_file/footer_file defaults. The "renders the real" test below still uses the
| shared `layoutNativeThemeCreatePage()` helper (which disables theme chrome
| via `layoutNativeDisableThemeChrome()`, same as every other layout-native
| theme's smoke test) for its own unrelated reasons; the dedicated
| `'renders real header, footer, and nav chrome'` test further down does NOT
| disable chrome, exercising Business's owned chrome for real the same way
| PlatformBespokeWidgetsTest exercises its own bespoke chrome.
|
*/

require_once dirname(__DIR__, 4) . '/tests/Packages/Support/ThemeLayoutNativeSupport.php';

function bootBusinessThemeForBespokeWidgetTests(): void
{
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    CapellCore::forcePackageInstalled(BusinessThemeServiceProvider::$packageName);

    // Business declares `capell-app/theme-foundation` as a real dependency
    // in its capell.json, so a normal install would mark Foundation
    // installed too. `PackagesTestCase` doesn't force that globally (most
    // theme packages under it don't need Foundation's runtime data prep),
    // and forcing it here alone would be too late -- Foundation's provider
    // already ran `packageBooted()` once during the initial app boot,
    // before this function's `forcePackageInstalled` call, so its
    // `registerPublicRuntimeData()` (gated behind `isPackageInstalled()`)
    // was skipped then. Re-registering + re-booting a fresh instance here,
    // now that the flag is set, mirrors the exact `register()`/`boot()`
    // re-run already used below for Business's own provider.
    CapellCore::forcePackageInstalled(FoundationThemeServiceProvider::$packageName);
    $foundationProvider = new FoundationThemeServiceProvider(app());
    $foundationProvider->register();
    $foundationProvider->boot();

    View::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/views');
    Lang::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/lang');

    $registry = resolve(ThemeRegistry::class);
    $provider = new BusinessThemeServiceProvider(app());
    $provider->register();
    $provider->boot($registry);
}

/**
 * @param  list<array<string, mixed>>  $sections
 * @return array<string, mixed>
 */
function callOutSectionOfType(array $sections, string $type): array
{
    $section = collect($sections)->firstWhere('type', $type);

    throw_unless(is_array($section), RuntimeException::class, sprintf('Expected a [%s] section in the demo copy under test.', $type));

    return $section;
}

it('renders the real, seeded homepage through the shared layout-builder pipeline', function (): void {
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    [$pageUrl, $siteName] = layoutNativeThemeCreatePage('business');

    $response = get($pageUrl->full_url);

    $response->assertOk();

    $html = $response->getContent();

    expect($html)->toBeString();

    // This test uses the shared `layoutNativeThemeCreatePage()` helper,
    // which disables theme chrome via `layoutNativeDisableThemeChrome()` for
    // every layout-native theme it seeds (see that helper's own docblock).
    // <header>/<footer>/<nav> are therefore not expected here -- that's not
    // a gap, it's this test deliberately exercising the widget pipeline in
    // isolation from chrome. Business's owned chrome rendering for real is
    // covered by the dedicated 'renders real header, footer, and nav
    // chrome' test below, which does not disable it.
    expect($html)
        ->toContain('Rapid Response Plumbing')
        ->not->toContain('capell-app/theme-business')
        ->not->toContain('authoring');

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders owned header, footer, and nav chrome on the seeded homepage through the theme chrome seam', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(
            siteNames: ['Business Chrome Render Test'],
            languageCodes: ['en'],
            baseUrl: 'https://business.chrome-render-test.test',
        ),
        themeKey: BusinessThemeServiceProvider::THEME_KEY,
        themeName: 'Trades and Local Services',
        contentProvider: new BusinessDemoContent,
    );

    $homepage = Page::query()
        ->where('meta->theme_demo->theme_key', BusinessThemeServiceProvider::THEME_KEY)
        ->where('meta->theme_demo->surface', 'homepage')
        ->firstOrFail();

    $homepage->loadMissing(['pageUrl.siteDomain', 'translations']);

    $theme = Theme::query()->where('key', BusinessThemeServiceProvider::THEME_KEY)->firstOrFail();

    expect($theme->meta['header_file'] ?? null)->toBe('capell-theme-business::business-header')
        ->and($theme->meta['footer_file'] ?? null)->toBe('capell-theme-business::business-footer');

    $pageUrl = $homepage->pageUrl;

    throw_unless($pageUrl instanceof PageUrl, RuntimeException::class, 'Expected the seeded homepage to have a PageUrl.');

    $response = get($pageUrl->full_url);

    $response->assertOk();

    $html = $response->getContent();

    expect($html)->toBeString();

    expect($html)
        ->toContain('class="rco-shell rco-header"')
        ->toContain('<header')
        ->toContain('<nav')
        ->toContain('<footer')
        ->toContain('Rapid Response Plumbing &amp; Electrical')
        ->toContain('Areas we cover')
        ->toContain('Get a quote')
        ->toContain('Services')
        ->toContain('About us')
        ->toContain('Unit 4, Canal Yard')
        ->toContain('id="main-content"')
        ->not->toContain('capell-app/theme-business')
        ->not->toContain('authoring');

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('rejects unsafe layout navigation urls while preserving safe public links', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $layout = (new Layout)->forceFill([
        'containers' => [
            'header' => [
                'meta' => [
                    'navigation' => [
                        'brand' => 'Safe Business',
                        'homeUrl' => 'javascript:alert(1)',
                        'ctaLabel' => 'Contact us',
                        'ctaUrl' => 'data:text/html,<script>alert(1)</script>',
                        'items' => [
                            ['label' => 'Services', 'url' => '/services'],
                            ['label' => 'External', 'url' => 'https://example.test/work'],
                            ['label' => 'Email', 'url' => 'mailto:team@example.test'],
                            ['label' => 'Unsafe script', 'url' => 'javascript:alert(2)'],
                            ['label' => 'Unsafe data', 'url' => 'data:text/html,unsafe'],
                        ],
                    ],
                ],
                'widgets' => [],
            ],
        ],
    ]);

    $contextReader = Mockery::mock(FrontendContextReader::class);
    $contextReader->shouldReceive('layout')->andReturn($layout);
    app()->instance(FrontendContextReader::class, $contextReader);

    $html = Blade::render('<x-capell-theme-business::business-header />');

    expect($html)
        ->toContain('href="/"')
        ->toContain('href="/services"')
        ->toContain('href="https://example.test/work"')
        ->toContain('href="mailto:team@example.test"')
        ->not->toContain('javascript:')
        ->not->toContain('data:text/html')
        ->not->toContain('Unsafe script')
        ->not->toContain('Unsafe data');

    CapellCore::clearPackages();
});

it('renders each bespoke widget view with real seeded copy and expected content fragments', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $demoContent = new BusinessDemoContent;
    $homepageCopy = $demoContent->sectionCopy('homepage');

    $availabilitySection = callOutSectionOfType($homepageCopy, 'emergency-availability-banner');
    $serviceAreaSection = callOutSectionOfType($homepageCopy, 'service-area-map-grid');
    $beforeAfterSection = callOutSectionOfType($homepageCopy, 'before-after-comparison');
    $quotePathSection = callOutSectionOfType($homepageCopy, 'quote-path-stepper');
    $accreditationSection = callOutSectionOfType($homepageCopy, 'accreditation-insurance-strips');
    $reviewSection = callOutSectionOfType($homepageCopy, 'review-proof-wall');
    $teamSection = callOutSectionOfType($homepageCopy, 'team-on-the-road-cards');

    $creator = resolve(WidgetCreator::class);

    $availabilityWidget = $creator->bespokeContentWidget('business-availability-render-test-1', 'Availability render test', WidgetComponentEnum::EmergencyAvailabilityBanner->value, $availabilitySection);
    $serviceAreaWidget = $creator->bespokeContentWidget('business-service-area-render-test-1', 'Service area render test', WidgetComponentEnum::ServiceAreaMapGrid->value, $serviceAreaSection);
    $beforeAfterWidget = $creator->bespokeContentWidget('business-before-after-render-test-1', 'Before/after render test', WidgetComponentEnum::BeforeAfterComparison->value, $beforeAfterSection);
    $quotePathWidget = $creator->bespokeContentWidget('business-quote-path-render-test-1', 'Quote path render test', WidgetComponentEnum::QuotePathStepper->value, $quotePathSection);
    $accreditationWidget = $creator->bespokeContentWidget('business-accreditation-render-test-1', 'Accreditation render test', WidgetComponentEnum::AccreditationInsuranceStrips->value, $accreditationSection);
    $reviewWidget = $creator->bespokeContentWidget('business-review-render-test-1', 'Review render test', WidgetComponentEnum::ReviewProofWall->value, $reviewSection);
    $teamWidget = $creator->bespokeContentWidget('business-team-render-test-1', 'Team render test', WidgetComponentEnum::TeamOnTheRoadCards->value, $teamSection);

    expect(view('capell-theme-business::widget.emergency-availability-banner', ['widget' => $availabilityWidget])->render())
        ->toContain('Fixed price', 'No work without your yes', 'Questions are welcome')
        // This site has no time zone, so its hours are shown without open or closed.
        ->toContain('Mon–Fri 7:30–18:00; Sat 8:00–13:00')
        ->not->toContain('data-opening-hours')
        ->not->toContain('tel:')
        ->not->toContain('capell-app/theme-business');

    expect(view('capell-theme-business::widget.service-area-map-grid', ['widget' => $serviceAreaWidget])->render())
        ->toContain('Riverside')
        ->toContain('"@type":"LocalBusiness"')
        ->not->toContain('capell-app/theme-business');

    expect(view('capell-theme-business::widget.before-after-comparison', ['widget' => $beforeAfterWidget])->render())
        ->toContain('A seized basin tap')
        ->toContain('data-compare-slider')
        ->toContain('aria-label="A seized basin tap before and after"')
        // The other pictures of the home page stand on the paper; these stand on the ink band.
        ->toContain('rco-section--band')
        ->not->toContain('capell-app/theme-business');

    expect(view('capell-theme-business::widget.quote-path-stepper', ['widget' => $quotePathWidget])->render())
        ->toContain('Tell us what has happened')
        ->not->toContain('tel:')
        ->not->toContain('capell-app/theme-business');

    expect(view('capell-theme-business::widget.accreditation-insurance-strips', ['widget' => $accreditationWidget])->render())
        ->toContain('Memberships and insurance', 'is a made up business', 'words in square brackets')
        ->not->toContain('Gas Safe Registered')->not->toContain('NICEIC')->not->toContain('Which?')
        ->toContain('class="rco-strip-caption"')
        ->not->toContain('capell-app/theme-business');

    // Outcome: visitors read the caption as a plain sentence-case line, not as a tracked uppercase label.
    $captionRule = preg_match('/\.rco-strip-caption\s*\{([^}]*)\}/', (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-business.css'), $matches) === 1 ? $matches[1] : '';
    expect($captionRule)->not->toBe('')
        ->and($captionRule)->not->toContain('text-transform')
        ->and($captionRule)->not->toContain('letter-spacing');

    expect(view('capell-theme-business::widget.review-proof-wall', ['widget' => $reviewWidget])->render())
        ->toContain('[')
        ->not->toContain('"@type":"AggregateRating"')
        ->not->toContain('out of 5')
        ->not->toContain('capell-app/theme-business');

    expect(view('capell-theme-business::widget.team-on-the-road-cards', ['widget' => $teamWidget])->render())
        ->toContain('Daniel Okafor')
        ->not->toContain('Gas Safe registered')->not->toContain('NICEIC')->not->toContain('capell-app/theme-business');

    $teamCredentials = callOutSectionOfType($demoContent->sectionCopy('detail'), 'team-on-the-road-cards');
    $teamCredentialsWidget = $creator->bespokeContentWidget('business-team-credentials-render-test-1', 'Team credentials render test', WidgetComponentEnum::TeamOnTheRoadCards->value, $teamCredentials);

    expect(view('capell-theme-business::widget.team-on-the-road-cards', ['widget' => $teamCredentialsWidget])->render())
        ->toContain('Burst pipes', 'Night call-outs')
        ->not->toContain('Gas Safe Registered')->not->toContain('NICEIC')->not->toContain('City &amp; Guilds')->not->toContain('18th Edition Wiring Regulations');

    CapellCore::clearPackages();
});

it('reserves a stable slot for accreditation logos without distorting arbitrary source ratios', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $section = callOutSectionOfType((new BusinessDemoContent)->sectionCopy('homepage'), 'accreditation-insurance-strips');
    $section['badges'] = [[
        'name' => 'Independent accreditation',
        'logo' => 'https://images.unsplash.com/accreditation-logo.svg',
    ]];

    $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'business-accreditation-logo-layout-test-1',
        name: 'Accreditation logo layout test',
        component: WidgetComponentEnum::AccreditationInsuranceStrips->value,
        meta: $section,
    );

    $html = view('capell-theme-business::widget.accreditation-insurance-strips', ['widget' => $widget])->render();
    $stylesheet = file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-business.css');

    $document = new RenderedHtml($html);
    $logo = $document->element('//img[@src="https://images.unsplash.com/accreditation-logo.svg"]');
    expect($logo->getAttribute('width'))->toBe('160')
        ->and($logo->getAttribute('height'))->toBe('40')
        ->and($logo->getAttribute('alt'))->toBe('Independent accreditation')
        ->and($logo->getAttribute('loading'))->toBe('lazy')
        ->and($logo->getAttribute('decoding'))->toBe('async');

    $widget->forceFill(['meta' => ['badges' => [
        ['name' => 'Text-only accreditation'],
        ['name' => 'Unsafe logo accreditation', 'logo' => 'javascript:alert(1)'],
    ]]]);
    $fallback = new RenderedHtml(view('capell-theme-business::widget.accreditation-insurance-strips', ['widget' => $widget])->render());

    expect($fallback->count('//img'))->toBe(0)
        ->and($fallback->count('//li[normalize-space(.)="Text-only accreditation"]'))->toBe(1)
        ->and($fallback->count('//li[normalize-space(.)="Unsafe logo accreditation"]'))->toBe(1);

    expect($stylesheet)
        ->toBeString()
        ->toMatch('/\\.rco-accreditation-logo\\s*\\{[^}]*block-size:\\s*2\\.5rem;[^}]*inline-size:\\s*10rem;[^}]*object-fit:\\s*contain;[^}]*\\}/s');

    CapellCore::clearPackages();
});

it('uses translated accessible names with language-controlled placeholder order', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $locale = app()->getLocale();
    Lang::addLines([
        'sections.reviews.rating_aria_label' => 'Sur 5 :rating',
        'sections.before_after.slider_aria_label' => 'Avant et après — :title',
    ], 'fr', 'capell-theme-business');
    app()->setLocale('fr');

    try {
        $review = (new Widget)->forceFill(['meta' => ['reviews' => [['rating' => 4, 'quote' => 'Reliable', 'author' => 'Priya N.']]]]);
        $comparison = (new Widget)->forceFill(['meta' => ['jobs' => [['title' => 'Under-sink pipe repair', 'beforeImage' => '/before.jpg', 'afterImage' => '/after.jpg']]]]);

        expect(view('capell-theme-business::widget.review-proof-wall', ['widget' => $review])->render())
            ->toContain('aria-label="Sur 5 4"')
            ->and(view('capell-theme-business::widget.before-after-comparison', ['widget' => $comparison])->render())
            ->toContain('aria-label="Avant et après — Under-sink pipe repair"');
    } finally {
        app()->setLocale($locale);
        CapellCore::clearPackages();
    }
});

it('renders the pricing-guide-table widget through the shared responsive-table-to-cards primitive', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $demoContent = new BusinessDemoContent;
    $pricingSection = callOutSectionOfType($demoContent->sectionCopy('directory'), 'pricing-guide-table');

    $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'business-pricing-render-test-1',
        name: 'Pricing render test',
        component: WidgetComponentEnum::PricingGuideTable->value,
        meta: $pricingSection,
    );

    $html = view('capell-theme-business::widget.pricing-guide-table', ['widget' => $widget])->render();

    expect($html)
        ->toContain('Burst or leaking pipe')
        ->toContain('Guide price')
        ->toContain('"@type":"Service"')
        ->not->toContain('capell-app/theme-business');

    CapellCore::clearPackages();
});

it('emits aggregate ratings only when independently supplied rating evidence is present', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'business-rating-evidence-test-1',
        name: 'Rating evidence test',
        component: WidgetComponentEnum::ReviewProofWall->value,
        meta: [
            'businessName' => 'Rapid Response Plumbing & Electrical',
            'aggregateRating' => ['ratingValue' => 4.8, 'reviewCount' => 127],
            'ratingSourceUrl' => 'https://reviews.example.test/rapid-response',
        ],
    );

    $html = view('capell-theme-business::widget.review-proof-wall', ['widget' => $widget])->render();

    expect($html)
        ->toContain('"@type":"AggregateRating"')
        ->toContain('"ratingValue":4.8')
        ->toContain('"reviewCount":127')
        ->toContain('https://reviews.example.test/rapid-response');

    CapellCore::clearPackages();
});

it('renders each emergency-availability-banner state with a distinct data-availability-state attribute', function (string $state): void {
    bootBusinessThemeForBespokeWidgetTests();

    $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'business-availability-state-test-' . $state,
        name: 'Availability state test',
        component: WidgetComponentEnum::EmergencyAvailabilityBanner->value,
        meta: ['state' => $state, 'phoneNumber' => '0808 157 0192'],
    );

    $html = view('capell-theme-business::widget.emergency-availability-banner', ['widget' => $widget])->render();

    expect($html)->toContain('data-availability-state="' . $state . '"');

    CapellCore::clearPackages();
})->with(['after-hours', 'closed']);

it('seeds real Layout containers and a page-content Widget through ThemeDemoPageInstaller', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(
            siteNames: ['Business Definition Test'],
            languageCodes: ['en'],
            baseUrl: 'https://business.definition-test.test',
            profile: 'after-hours',
        ),
        themeKey: BusinessThemeServiceProvider::THEME_KEY,
        themeName: 'Trades and Local Services',
        contentProvider: new BusinessDemoContent,
    );

    $homepage = Page::query()
        ->where('meta->theme_demo->theme_key', BusinessThemeServiceProvider::THEME_KEY)
        ->where('meta->theme_demo->surface', 'homepage')
        ->firstOrFail();
    $site = $homepage->site()->firstOrFail();

    $layout = $homepage->layout;

    throw_unless($layout instanceof Layout, RuntimeException::class, 'Expected the seeded homepage to have a Layout.');

    $mainContainerWidgets = data_get($layout->containers, 'main.widgets', []);
    throw_unless(is_array($mainContainerWidgets), RuntimeException::class, 'Expected the main container widgets to be an array.');

    $widgetKeys = collect($mainContainerWidgets)->pluck('widget_key')->all();
    $theme = Theme::query()->where('key', BusinessThemeServiceProvider::THEME_KEY)->firstOrFail();

    expect(data_get($layout->containers, 'main.meta.html_class'))->toBe('rco-shell')
        ->and(data_get($theme->meta, 'editor.preset.active'))->toBe('after-hours')
        ->and(data_get($layout->containers, 'header.meta.navigation.brand'))->toBe('Rapid Response Plumbing & Electrical')
        ->and(data_get($layout->containers, 'footer.meta.footer.brand'))->toBe('Rapid Response Plumbing & Electrical')
        ->and($widgetKeys)->toBe([
            WidgetCreator::keyForSite('business-hero-homepage-1', $site),
            'page-content',
            WidgetCreator::keyForSite('business-emergency-availability-banner-homepage-1', $site),
            WidgetCreator::keyForSite('business-pricing-guide-table-homepage-1', $site),
            WidgetCreator::keyForSite('business-review-proof-wall-homepage-1', $site),
            WidgetCreator::keyForSite('business-before-after-comparison-homepage-1', $site),
            WidgetCreator::keyForSite('business-quote-path-stepper-homepage-1', $site),
            WidgetCreator::keyForSite('business-service-area-map-grid-homepage-1', $site),
            WidgetCreator::keyForSite('business-team-on-the-road-cards-homepage-1', $site),
            WidgetCreator::keyForSite('business-accreditation-insurance-strips-homepage-1', $site),
            WidgetCreator::keyForSite('business-common-questions-homepage-1', $site),
            WidgetCreator::keyForSite('business-quote-path-stepper-homepage-2', $site),
        ]);

    $availabilityWidget = Widget::query()->where('key', WidgetCreator::keyForSite('business-emergency-availability-banner-homepage-1', $site))->firstOrFail();

    expect($availabilityWidget->component)->toBe(WidgetComponentEnum::EmergencyAvailabilityBanner->value)
        ->and($availabilityWidget->meta['hours'] ?? null)->toBeArray()
        ->and($availabilityWidget->name)->toBe('Opening hours and promises');

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('says what the photograph of every sample page shows, in each language of the site', function (): void {
    bootBusinessThemeForBespokeWidgetTests();
    Storage::fake('public');
    config(['media-library.disk_name' => 'public']);

    ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(siteNames: ['Described pictures'], languageCodes: ['en', 'de'], baseUrl: 'https://business.pictures.test'),
        themeKey: BusinessThemeServiceProvider::THEME_KEY,
        themeName: 'Trades and Local Services',
        contentProvider: new BusinessDemoContent,
    );

    $pages = Page::query()->with('translations')->where('meta->theme_demo->theme_key', BusinessThemeServiceProvider::THEME_KEY)->get()->keyBy('id');
    $pictures = Media::query()->with('translations')->where('model_type', (new Page)->getMorphClass())->whereIn('model_id', $pages->keys())->get();
    $undescribed = [];

    foreach ($pictures as $picture) {
        $page = $pages->get($picture->model_id);

        foreach ($page->translations ?? [] as $translation) {
            if (blank($picture->getAltText($translation->language_id))) {
                $undescribed[] = $page?->name . ': ' . $picture->file_name;
            }
        }
    }

    expect($undescribed)->toBe([])
        ->and($pictures)->not->toBeEmpty();

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('throws a clear error naming the missing key when a widget references an unregistered bespoke component', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $registry = resolve(RenderableRegistry::class);

    expect($registry->get('layout-widget', WidgetComponentEnum::EmergencyAvailabilityBanner->value)->blade)
        ->toBe('capell-theme-business::widget.emergency-availability-banner');

    expect(fn () => $registry->get('layout-widget', 'capell.widget.business.does-not-exist'))
        ->toThrow(InvalidArgumentException::class, 'Renderable [capell.widget.business.does-not-exist] of type [layout-widget] is not registered.');

    CapellCore::clearPackages();
});

/*
|--------------------------------------------------------------------------
| Business hero
|--------------------------------------------------------------------------
|
| The homepage used to open with the page title as the h1 and the intro
| heading as an h2 straight under it, in one narrow column with nothing on
| the right. The hero is now one widget: one h1, the intro, a quote button, a
| call button and a photograph.
|
*/

it('opens the seeded homepage with one h1 in the hero, a photograph beside it and no repeated title', function (): void {
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    [$pageUrl] = layoutNativeThemeCreatePage('business');

    $response = get($pageUrl->full_url);
    $response->assertOk();

    $html = (string) $response->getContent();
    $page = new RenderedHtml($html);

    expect($page->count('//h1'))->toBe(1)
        ->and($page->count('//section[@data-widget="hero"]//h1'))->toBe(1);

    $hero = '//section[@data-widget="hero"]';
    $heading = trim($page->element($hero . '//h1')->textContent);

    // The page title and the hero heading must not both open the page.
    expect($heading)->not->toBe('')
        ->and(substr_count($html, $heading))->toBe(1)
        ->and($page->count('//h1/following::h2[normalize-space(.)="' . $heading . '"]'))->toBe(0);

    // The photograph sits in the hero, with the size the browser needs to
    // reserve its space, a description, and no lazy loading above the fold.
    $image = $page->element($hero . '//img');

    expect($image->getAttribute('src'))->toContain('/demo-media/local-services/')
        ->and($image->getAttribute('width'))->toBe('1600')
        ->and($image->getAttribute('height'))->toBe('1200')
        ->and(trim($image->getAttribute('alt')))->not->toBe('')
        ->and($image->getAttribute('loading'))->not->toBe('lazy');

    // Quote and call each resolve to a real destination.
    $links = $page->count($hero . '//a[@href and @href!="#" and normalize-space(.)!=""]');

    expect($links)->toBe(2)
        ->and($page->count($hero . '//a[@href="#"]'))->toBe(0)
        ->and($html)->not->toContain('href="#"')
        ->not->toContain('capell-app/theme-business')
        ->not->toContain('authoring');

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders only safe hero links and media from the owner content', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $section = collect((new BusinessDemoContent)->sectionCopy('homepage'))->firstWhere('type', 'hero');

    expect($section)->toBeArray();
    assert(is_array($section));

    $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
        'business-hero-unsafe-render-test-1',
        'Hero unsafe render test',
        WidgetComponentEnum::Hero->value,
        [
            ...$section,
            'primaryUrl' => 'javascript:alert(1)',
            'mediaUrl' => 'data:text/html,<script>alert(1)</script>',
            'phoneNumber' => '',
            'reviewsUrl' => 'javascript:alert(2)',
        ],
    );

    $rendered = view('capell-theme-business::widget.hero-opening', ['widget' => $widget])->render();
    $page = new RenderedHtml($rendered);

    expect($page->count('//h1'))->toBe(1)
        ->and($page->count('//a'))->toBe(0)
        ->and($page->count('//img'))->toBe(0)
        ->and($rendered)->not->toContain('javascript:')
        ->not->toContain('data:text/html');

    CapellCore::clearPackages();
});

it('draws the picture that the owner chose in place of the one from the sample, however it was added', function (array $source, string $address): void {
    // Bug caught: after Replace with an uploaded file or a link, the hero kept the photograph of the sample.
    bootBusinessThemeForBespokeWidgetTests();

    $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
        'business-hero-replaced-picture-test-1',
        'Hero with a picture of its own',
        WidgetComponentEnum::Hero->value,
        ['heading' => 'Plumbers', 'mediaUrl' => '/sample/pipe.webp', 'mediaAlt' => 'A pipe', 'image_source' => $source],
    );
    $image = new RenderedHtml(view('capell-theme-business::widget.hero-opening', ['widget' => $widget])->render())->element('//img');

    expect(str_ends_with($image->getAttribute('src'), $address))->toBeTrue()
        ->and($image->getAttribute('alt'))->toBe($address === '/sample/pipe.webp' ? 'A pipe' : '');

    CapellCore::clearPackages();
})->with([
    'an upload' => [['type' => 'upload', 'path' => 'capell/image-sources/van.jpg'], 'capell/image-sources/van.jpg'],
    'a link' => [['type' => 'url', 'url' => '/images/van.jpg'], '/images/van.jpg'],
    'nothing yet' => [['type' => 'media'], '/sample/pipe.webp'],
]);

it('does not render a hero without a heading, so the page title keeps the h1', function (): void {
    bootBusinessThemeForBespokeWidgetTests();

    $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
        'business-hero-empty-render-test-1',
        'Hero empty render test',
        WidgetComponentEnum::Hero->value,
        ['type' => 'hero', 'heading' => '', 'summary' => 'Orphan summary'],
    );

    expect(trim(view('capell-theme-business::widget.hero-opening', ['widget' => $widget])->render()))->toBe('')
        // A hero that printed nothing must not have taken the page's h1.
        ->and(ResolveHeroHeadingLevelAction::run())->toBe('h1');

    CapellCore::clearPackages();
});
