<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\LayoutBuilder\Actions\ResolveWidgetPickerPreviewAction;
use Capell\LayoutBuilder\Data\WidgetPickerPreviewData;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\Creator\TypeCreator;
use Capell\ThemeBusiness\BusinessThemeServiceProvider;
use Illuminate\Support\Facades\Lang;

function businessPickerBoot(): void
{
    CapellCore::forcePackageInstalled(FoundationThemeServiceProvider::$packageName);
    CapellCore::forcePackageInstalled(BusinessThemeServiceProvider::$packageName);
    Lang::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/lang');

    $provider = new BusinessThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));
}

function businessPickerDone(): void
{
    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
}

function businessPickerCard(string $component, string $storedName): WidgetPickerPreviewData
{
    $widget = new Widget(['key' => 'picker-check', 'name' => $storedName, 'component' => $component, 'status' => true]);
    $widget->setRelation('image', null);
    $widget->setRelation('blueprint', resolve(TypeCreator::class)->defaultWidgetType());

    return ResolveWidgetPickerPreviewAction::run($widget);
}

it('gives every Business widget a plain name and description in the Add widget picker', function (): void {
    businessPickerBoot();
    $components = array_keys(resolve(RenderableRegistry::class)->allForType('layout-widget'));
    $components = array_values(array_filter($components, static fn (string $key): bool => str_starts_with($key, 'capell.widget.business.')));

    $generic = __('capell-layout-builder::type.default_widget_description');

    expect($components)->not->toBeEmpty();

    foreach ($components as $component) {
        // Named as the demo content names it, e.g. "Business Hero (home)".
        $card = businessPickerCard($component, 'Business Some-section (home)');

        // Bug caught: Business widgets showed the shared fallback text and an internal "Business X (surface)" name.
        expect($card->description)->not->toBe('')
            ->and($card->description)->not->toBe($generic)
            ->and($card->description)->not->toContain('general-purpose')
            ->and($card->name)->not->toStartWith('Business ')
            ->and($card->name)->toContain('(Home)');
    }

    businessPickerDone();
});

it('keeps the name an editor gave a Business widget', function (): void {
    businessPickerBoot();
    $component = collect(resolve(RenderableRegistry::class)->allForType('layout-widget'))
        ->keys()
        ->first(static fn (string $key): bool => str_starts_with($key, 'capell.widget.business.'), '');

    expect(businessPickerCard($component, 'Spring banner')->name)->toBe('Spring banner');

    businessPickerDone();
});
