<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness;

use Capell\Core\Data\RenderableDefinitionData;
use Capell\Core\Data\VendorAssetData;
use Capell\Core\Enums\FrontendRuntime;
use Capell\Core\Enums\VendorAssetEnum;
use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Theme;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Data\ThemeDefinitionData;
use Capell\Core\ThemeStudio\Data\ThemePresetData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Support\Assets\PackagedThemeStylesheet;
use Capell\FoundationTheme\Support\Editor\StandardThemeEditorSchema;
use Capell\FoundationTheme\Support\Providers\AbstractThemeServiceProvider;
use Capell\FoundationTheme\Support\Providers\RegistersLayoutNativeThemeDefaults;
use Capell\FoundationTheme\Support\Providers\RegistersWidgetPickerCopy;
use Capell\LayoutBuilder\Contracts\Extenders\WidgetContentExtender;
use Capell\LayoutBuilder\Enums\WidgetGeneralFieldEnum;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;
use Capell\ThemeBusiness\Filament\Extenders\BusinessWidgetContentExtender;
use Capell\ThemeBusiness\Providers\ConsoleServiceProvider;
use Capell\ThemeBusiness\Support\Interceptors\Themes\BusinessThemeInterceptor;
use Illuminate\Support\Facades\Blade;
use Override;

/**
 * Definition-only, layout-native theme provider for Business — the
 * service-business (quote-led trades and local services) vertical theme,
 * modelled on `Capell\ThemePlatform\PlatformThemeServiceProvider`.
 * Registers a `ThemeDefinitionData`, the shared `header`/`footer` layout
 * areas, and ten bespoke `capell.widget.business.*` widgets (Part 2 §E).
 * It registers no `ThemeRenderer` or section renderers, so every public
 * surface renders through the shared `x-capell::layout` + layout-builder
 * container pipeline instead of a theme-owned page shell.
 *
 * Two Theme Studio presets (Wave 5 spec): `business` (high-vis accent, bold
 * headings, bordered cards, light surface) and `after-hours` (dark dispatch
 * console — the "closed"/emergency-hours counterpart). Layout-native themes
 * render entirely through Layout Builder widgets, so each signature widget declares
 * its >= 2 variants by branching on a payload `variant` key instead — see
 * each `resources/views/widget/*.blade.php` file's own docblock for its
 * specific variant pair.
 */
final class BusinessThemeServiceProvider extends AbstractThemeServiceProvider
{
    use RegistersLayoutNativeThemeDefaults;
    use RegistersWidgetPickerCopy;

    public const string THEME_KEY = 'business';

    public const string CSS_SOURCE = 'resources/css/theme-business.css';

    public const string CSS_CONDITION = 'theme-css:business';

    public static string $packageName = 'capell-app/theme-business';

    public static function definition(): ThemeDefinitionData
    {
        return new ThemeDefinitionData(
            key: self::THEME_KEY,
            name: 'Trades and Local Services',
            description: 'For plumbers, electricians and other trades, with prices, reviews and a number to call.',
            package: self::$packageName,
            previewImage: '/vendor/capell/themes/business.webp',
            tags: ['Trades', 'Local Services', 'Service Business', 'Conversion', 'Emergency Callout'],
            bestFit: ['Plumbers and electricians', 'Local clinics and salons', 'Home-service contractors', 'Emergency call-out trades', 'Field-service businesses'],
            presets: [
                new ThemePresetData(
                    key: self::THEME_KEY,
                    name: 'Daytime',
                    description: 'Daytime visual preset: a high-visibility amber accent on a clean white surface, bold headings, and bordered cards — built for quote-led trades and local-service conversion.',
                    previewImage: '/vendor/capell/themes/business.webp',
                    values: [
                        'primaryColor' => '#1c2530',
                        // Core replaces an accent below 4.5:1 on the surface with the text colour, so this is the amber that stays.
                        'accentColor' => '#b45309',
                        'neutralColor' => '#1c2530',
                        'surfaceColor' => '#ffffff',
                        'foregroundColor' => '#1c2530',
                        'headingFont' => 'sora',
                        'bodyFont' => 'inter',
                        'spacing' => 'balanced',
                        'alignment' => 'left',
                        'cardStyle' => 'bordered',
                        'navigationStyle' => 'prominent',
                        'layoutPresentation' => 'structured',
                        'motionIntensity' => 'subtle',
                        'mediaTreatment' => 'natural',
                        'radius' => 'md',
                        'headingScale' => 'expressive',
                        'cardDensity' => 'comfortable',
                        'availabilityEmphasis' => 'standard',
                    ],
                ),
                new ThemePresetData(
                    key: 'after-hours',
                    name: 'After Hours',
                    description: 'A dark "dispatch console" counterpart for businesses that also work at night — near-black surface, the same amber accent turned into a glowing beacon, bordered cards.',
                    previewImage: '/vendor/capell/themes/business.webp',
                    values: [
                        'primaryColor' => '#f4f1ea',
                        'accentColor' => '#f59e0b',
                        'neutralColor' => '#11151b',
                        'surfaceColor' => '#0d1117',
                        'foregroundColor' => '#f4f1ea',
                        'spacing' => 'balanced',
                        'alignment' => 'left',
                        'cardStyle' => 'bordered',
                        'navigationStyle' => 'prominent',
                        'layoutPresentation' => 'structured',
                        'motionIntensity' => 'subtle',
                        'mediaTreatment' => 'natural',
                        'radius' => 'md',
                        'headingScale' => 'expressive',
                        'cardDensity' => 'comfortable',
                        'availabilityEmphasis' => 'standard',
                    ],
                    typePairing: 'archivo+ibm-plex-sans',
                ),
            ],
            assets: ['css' => PackagedThemeStylesheet::publicPath(self::THEME_KEY)],
            runtime: FrontendRuntime::Blade,
            frontend: [
                'colourUses' => ['primaryColor' => 'capell-theme-business::theme.primary_colour_use'],
                'runtime' => ['uses_foundation_script' => true],
                'editor' => StandardThemeEditorSchema::withExtraTokens(
                    groups: ['identity' => ['availabilityEmphasis']],
                    tokens: ['availabilityEmphasis' => ['options' => ['discreet', 'standard', 'urgent']]],
                    without: ['overlayTreatment'],
                ),
            ],
            extends: 'default',
        );
    }

    #[Override]
    public function register(): void
    {
        parent::register();

        $this->app->register(ConsoleServiceProvider::class);
        $this->app->tag(BusinessWidgetContentExtender::class, WidgetContentExtender::TAG);
    }

    #[Override]
    protected function bootTheme(ThemeRegistry $registry): void
    {
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'capell-theme-business');

        $this->registerWidgetPickerCopy('capell-theme-business', 'Business', array_column(WidgetComponentEnum::cases(), 'value', 'name'), static fn (string $key, string $field): mixed => trans('capell-theme-business::widget_picker.' . $key . '.' . $field), array_combine(array_column(WidgetComponentEnum::cases(), 'name'), array_map(static fn (WidgetComponentEnum $widget): string => $widget->icon(), WidgetComponentEnum::cases())), [WidgetComponentEnum::Hero->value => [WidgetGeneralFieldEnum::Picture]]);

        // See RegistersLayoutNativeThemeDefaults::registerThemeViewNamespace()'s
        // docblock for why this theme needs both a plain view namespace AND
        // an anonymous-component namespace registered for the same views —
        // mirrors PlatformThemeServiceProvider's identical registration.
        $this->registerThemeViewNamespace('capell-theme-business', __DIR__ . '/../resources/views');

        // Class-based Blade components (QuoteRequestPath, BlogTipsRail) live
        // under their own PHP namespace and need a *component* namespace
        // registration (resolves `<x-capell-theme-business::quote-request-path>`
        // to `Capell\ThemeBusiness\View\Components\QuoteRequestPath`),
        // distinct from the anonymous-view-component namespace above —
        // mirrors FoundationThemeServiceProvider's
        // `Blade::componentNamespace('Capell\FoundationTheme\View\Components', 'capell-theme-foundation')`
        // registration for the same reason.
        Blade::componentNamespace('Capell\\ThemeBusiness\\View\\Components', 'capell-theme-business');

        $this->registerVendorCssAssets();
        $this->registerLayoutAreas();
        $this->registerBespokeWidgetRenderables();
        $this->registerModelInterceptors();

        // Definition-only registration: this theme ships no ThemeRenderer or
        // section renderers. Public pages render through the shared
        // `x-capell::layout` + layout-builder container pipeline instead of a
        // theme-owned page shell.
        $registry->register(definition: self::definition());
    }

    private function registerVendorCssAssets(): void
    {
        CapellCore::registerVendorAsset(new VendorAssetData(
            type: VendorAssetEnum::TailwindImport,
            value: self::CSS_SOURCE,
            packageName: self::$packageName,
            condition: self::CSS_CONDITION,
        ));
        CapellCore::registerVendorAsset(VendorAssetData::tailwindSource('resources/views/**/*.blade.php', self::$packageName));
    }

    /**
     * Registers this theme's own layout-builder areas: `header` and
     * `footer`, via `RegistersLayoutNativeThemeDefaults::registerStandardLayoutAreas()`.
     * Business renders its owned local-service header and footer through the
     * standard per-theme chrome seam. Editors can still replace either area
     * with normal Layout Builder widgets.
     */
    private function registerLayoutAreas(): void
    {
        $this->registerStandardLayoutAreas();
    }

    /**
     * Sets `header_file`/`footer_file` on this theme's `Theme` row so public
     * pages render Business-owned header/footer chrome, mirroring
     * `PlatformThemeServiceProvider::registerModelInterceptors()`.
     */
    private function registerModelInterceptors(): void
    {
        CapellCore::registerModelInterceptor(Theme::class, interceptorClass: BusinessThemeInterceptor::class, key: self::THEME_KEY);
        $this->registerThemeChrome(self::THEME_KEY, BusinessThemeInterceptor::HEADER, BusinessThemeInterceptor::FOOTER);
    }

    /**
     * Registers Business's ten bespoke layout-builder widget component
     * keys (`capell.widget.business.*`) against the shared
     * `RenderableRegistry`, mirroring
     * `PlatformThemeServiceProvider::registerBespokeWidgetRenderables()`.
     *
     * Defensive registration, NOT graceful degradation at render time: each
     * blade target is only registered if `view()->exists()` for it.
     */
    private function registerBespokeWidgetRenderables(): void
    {
        $registry = resolve(RenderableRegistry::class);

        $blade = [
            WidgetComponentEnum::Hero->value => 'capell-theme-business::widget.hero-opening',
            WidgetComponentEnum::ServiceAreaMapGrid->value => 'capell-theme-business::widget.service-area-map-grid',
            WidgetComponentEnum::BeforeAfterComparison->value => 'capell-theme-business::widget.before-after-comparison',
            WidgetComponentEnum::EmergencyAvailabilityBanner->value => 'capell-theme-business::widget.emergency-availability-banner',
            WidgetComponentEnum::QuotePathStepper->value => 'capell-theme-business::widget.quote-path-stepper',
            WidgetComponentEnum::AccreditationInsuranceStrips->value => 'capell-theme-business::widget.accreditation-insurance-strips',
            WidgetComponentEnum::ReviewProofWall->value => 'capell-theme-business::widget.review-proof-wall',
            WidgetComponentEnum::PricingGuideTable->value => 'capell-theme-business::widget.pricing-guide-table',
            WidgetComponentEnum::TeamOnTheRoadCards->value => 'capell-theme-business::widget.team-on-the-road-cards',
            WidgetComponentEnum::CommonQuestions->value => 'capell-theme-business::widget.common-questions',
        ];

        foreach (WidgetComponentEnum::cases() as $widgetComponent) {
            $bladeView = $blade[$widgetComponent->value];

            if (! view()->exists($bladeView)) {
                continue;
            }

            $registry->register(new RenderableDefinitionData(
                key: $widgetComponent->value,
                type: 'layout-widget',
                blade: $bladeView,
            ));
        }
    }
}
