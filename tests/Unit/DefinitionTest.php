<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\ThemeStudio\Actions\ResolveBrandProfileAction;
use Capell\Core\ThemeStudio\Assets\ThemeTokenRenderer;
use Capell\Core\ThemeStudio\Data\BrandProfileData;
use Capell\Core\ThemeStudio\Data\ThemeFrontendBuildAssetsData;
use Capell\Core\ThemeStudio\Data\ThemeOverrideData;
use Capell\Core\ThemeStudio\Data\ThemePresetData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\ThemeBusiness\BusinessThemeServiceProvider;

it('defines the business theme contract', function (): void {
    $definition = BusinessThemeServiceProvider::definition();

    expect($definition->package)->toBe('capell-app/theme-business')
        ->and($definition->key)->toBe(BusinessThemeServiceProvider::THEME_KEY)
        ->and($definition->name)->toBe('Trades and Local Services')
        ->and($definition->extends)->toBe('default')
        ->and($definition->runtime->value)->toBe('blade')
        ->and($definition->assets)->toBe([])
        ->and($definition->frontendBuildAssets())->toBeInstanceOf(ThemeFrontendBuildAssetsData::class)
        ->and($definition->frontendBuildAssets()?->cssSource)->toBe('resources/css/theme-business.css')
        ->and($definition->frontendBuildAssets()?->cssBuildInput)->toBe('resources/css/capell/themes/business.css')
        ->and($definition->frontendBuildAssets()?->condition)->toBe('theme-css:business')
        ->and($definition->presets)->toHaveCount(2);
});

it('declares the business and after-hours presets with distinct surface colours', function (): void {
    $definition = BusinessThemeServiceProvider::definition();

    $presetKeys = collect($definition->presets)->map(fn ($preset) => $preset->key)->all();

    expect($presetKeys)->toBe(['business', 'after-hours']);

    $callOutPreset = collect($definition->presets)->firstWhere('key', 'business');
    $afterHoursPreset = collect($definition->presets)->firstWhere('key', 'after-hours');

    throw_unless($callOutPreset instanceof ThemePresetData, RuntimeException::class, 'Expected a "business" preset.');
    throw_unless($afterHoursPreset instanceof ThemePresetData, RuntimeException::class, 'Expected an "after-hours" preset.');

    expect($callOutPreset->values)->toHaveKey('surfaceColor')
        ->and($afterHoursPreset->values)->toHaveKey('surfaceColor')
        ->and($callOutPreset->values['surfaceColor'])->not->toBe($afterHoursPreset->values['surfaceColor']);
});

it('registers business as definition-only with no legacy renderer', function (): void {
    CapellCore::clearPackages();
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    CapellCore::forcePackageInstalled(BusinessThemeServiceProvider::$packageName);

    $registry = resolve(ThemeRegistry::class);
    $provider = new BusinessThemeServiceProvider(app());
    $provider->register();
    $provider->boot($registry);

    expect($registry->has(BusinessThemeServiceProvider::THEME_KEY))->toBeTrue();

    CapellCore::clearPackages();
});

it('renders each business identity choice and rejects unsupported choices', function (): void {
    $definition = BusinessThemeServiceProvider::definition();
    $groups = $definition->frontendEditorGroups();
    $tokens = $definition->frontendEditorTokens();

    expect($groups['identity'])->toBe(['availabilityEmphasis'])
        ->and($tokens['availabilityEmphasis']['options'])->toBe(['discreet', 'standard', 'urgent']);

    foreach ($definition->presets as $preset) {
        expect($preset->values['availabilityEmphasis'] ?? null)->toBe('standard');
    }

    foreach ($tokens['availabilityEmphasis']['options'] as $option) {
        $profile = ResolveBrandProfileAction::run(
            new BrandProfileData,
            $definition,
            new ThemeOverrideData(themeKey: $definition->key, values: ['availabilityEmphasis' => $option]),
        );
        $rendered = (new ThemeTokenRenderer)->css($profile);
        preg_match('/--theme-availability-emphasis\s*:\s*([^;]+);/', $rendered, $declaration);

        expect($declaration[1] ?? null)->toBe($option);
    }

    $invalid = ResolveBrandProfileAction::run(
        new BrandProfileData,
        $definition,
        new ThemeOverrideData(themeKey: $definition->key, values: ['availabilityEmphasis' => 'unsupported-choice']),
    );

    expect((new ThemeTokenRenderer)->css($invalid))->not->toContain('--theme-availability-emphasis');
});

it('consumes the business identity options in the theme stylesheet', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-business.css');

    foreach (['discreet', 'standard', 'urgent'] as $option) {
        $block = 'style(--theme-availability-emphasis: ' . $option . ')';

        if ($option === 'standard') {
            expect($css)->not->toContain($block);

            continue;
        }

        expect($css)->toContain($block);
    }
});
