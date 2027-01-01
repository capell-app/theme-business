<?php

declare(strict_types=1);

use Capell\Core\Contracts\Capabilities\FormCatalogue;
use Capell\Core\Data\Capabilities\FormReferenceData;
use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Blueprint;
use Capell\Core\Models\Layout;
use Capell\Core\Models\Page;
use Capell\Core\Models\Site;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\LayoutBuilder\Livewire\Filament\LayoutBuilder;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Testing\WidgetFormRules;
use Capell\Tests\Support\Concerns\CreatesAdminUser;
use Capell\ThemeBusiness\BusinessThemeServiceProvider;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/*
 * A section may hold content that is older than the rules of its fields. An owner who changes something else must be
 * able to save it, and a value that they do change has to follow the rules.
 */

uses(CreatesAdminUser::class);

beforeEach(function (): void {
    CapellCore::forcePackageInstalled(FoundationThemeServiceProvider::$packageName);
    CapellCore::forcePackageInstalled(BusinessThemeServiceProvider::$packageName);
    View::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/views');
    Lang::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/lang');
    $provider = new BusinessThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));

    test()->actingAsAdmin();
});

afterEach(function (): void {
    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

/**
 * Opens a section that holds this content in the panel of the visual editor.
 *
 * @param  array<string, mixed>  $meta
 * @return array{Testable, Widget}
 */
function businessOpenedSection(WidgetComponentEnum $component, array $meta, ?string $timezone = null): array
{
    $site = Site::factory()->create(['admin' => ['timezone' => $timezone]]);
    $widget = Widget::factory()->create([
        'key' => 'section',
        'blueprint_id' => Blueprint::factory()->create(['type' => 'widget'])->getKey(),
        'meta' => ['component' => $component->value, ...$meta],
    ]);
    $layout = Layout::factory()->site($site)->create(['containers' => ['main' => ['widgets' => [['widget_key' => 'section', 'occurrence' => 1]]]]]);
    $page = Page::factory()->create(['site_id' => $site->getKey(), 'layout_id' => $layout->getKey()]);
    $editor = Livewire::test(LayoutBuilder::class, ['layoutId' => $layout->getKey(), 'siteId' => $site->getKey(), 'pageId' => $page->getKey(), 'pageClass' => Page::class])
        ->call('openInspectorWidget', 'main', 0);

    return [$editor, $widget];
}

/** The path of a field in the first row of a list. */
function businessRowField(Testable $editor, string $list, string $field): string
{
    $rows = $editor->get('inspectorWidgetData.meta.' . $list);

    return 'inspectorWidgetData.meta.' . $list . '.' . array_key_first(is_array($rows) ? $rows : []) . '.' . $field;
}

it('saves content that is older than the rules, and keeps every stored value', function (WidgetComponentEnum $component, array $meta, array $change): void {
    [$editor, $widget] = businessOpenedSection($component, $meta);

    $editor->set('inspectorWidgetData.meta.' . array_key_first($change), Arr::first($change))
        ->call('saveInspectorWidget')
        ->assertHasNoErrors();

    $saved = $widget->refresh()->meta;

    foreach ([...$meta, ...$change] as $key => $value) {
        $stored = data_get($saved, $key);

        // A form adds the empty fields of a row; none of the stored ones may change.
        expect(is_array($value) ? array_map(static fn (mixed $row, mixed $was): mixed => is_array($was) ? array_intersect_key((array) $row, $was) : $row, (array) $stored, $value) : $stored)
            ->toEqual(is_array($value) ? array_values($value) : $value, $key);
    }
})->with([
    'a promise that is too long' => [WidgetComponentEnum::EmergencyAvailabilityBanner, ['responseTime' => str_repeat('Within the hour ', 5), 'phoneNumber' => 'Call Sam on 0808 157 0192', 'closedDates' => [['date' => '2026-12-25']]], ['priceFact' => 'Fixed price']],
    'a button that calls' => [WidgetComponentEnum::Hero, ['heading' => str_repeat('Plumbers ', 30), 'primaryLabel' => 'Call us', 'primaryUrl' => 'tel:08081570192', 'ratingValue' => 9.75, 'reviewCount' => -1], ['summary' => 'New words']],
    'prices without a job, and more than fifty' => [WidgetComponentEnum::PricingGuideTable, ['variant' => 'old-look', 'rows' => [['price' => 'from £90'], ...array_fill(0, 59, ['job' => 'Tap', 'price' => str_repeat('£', 70)])]], ['heading' => 'Prices']],
    'a review without words' => [WidgetComponentEnum::ReviewProofWall, ['reviews' => [['author' => 'Ann', 'rating' => 7], ['quote' => 'Good']]], ['heading' => 'Reviews']],
    'an address that is no email address' => [WidgetComponentEnum::QuotePathStepper, ['emailAddress' => 'ask at the desk', 'steps' => [['summary' => 'We call you']]], ['heading' => 'Quotes']],
]);

it('holds a value that the owner changes to the rules', function (): void {
    [$hero, $heroWidget] = businessOpenedSection(WidgetComponentEnum::Hero, ['heading' => 'Plumbers', 'primaryUrl' => 'tel:08081570192', 'ratingValue' => 9.75]);
    $hero->set('inspectorWidgetData.meta.primaryUrl', 'javascript:alert(1)')
        ->set('inspectorWidgetData.meta.ratingValue', '9.5')
        ->set('inspectorWidgetData.meta.phoneNumber', 'no number')
        ->call('saveInspectorWidget')
        ->assertHasErrors(['inspectorWidgetData.meta.primaryUrl', 'inspectorWidgetData.meta.ratingValue', 'inspectorWidgetData.meta.phoneNumber']);

    expect(data_get($heroWidget->refresh()->meta, 'primaryUrl'))->toBe('tel:08081570192');
});

it('takes a button that writes an email or rings a number', function (string $address): void {
    [$hero, $widget] = businessOpenedSection(WidgetComponentEnum::Hero, ['heading' => 'Plumbers', 'primaryLabel' => 'Ask', 'primaryUrl' => '/ask']);

    // Bug caught: with one such button the whole block could not be saved any more.
    $hero->set('inspectorWidgetData.meta.primaryUrl', $address)->call('saveInspectorWidget')->assertHasNoErrors();
    expect(data_get($widget->refresh()->meta, 'primaryUrl'))->toBe($address);
})->with(['mailto:desk@example.test', 'tel:08081570192']);

it('asks for a job name that the owner takes away', function (): void {
    [$editor] = businessOpenedSection(WidgetComponentEnum::PricingGuideTable, ['rows' => [['job' => 'Boiler service', 'price' => '£90']]]);
    $job = businessRowField($editor, 'rows', 'job');

    $editor->set($job, '')->call('saveInspectorWidget')->assertHasErrors([$job]);
});

it('stores closed dates, and a telephone number for the strip', function (): void {
    [$editor, $widget] = businessOpenedSection(WidgetComponentEnum::EmergencyAvailabilityBanner, ['phoneNumber' => '0808 157 0192', 'closedDates' => [['date' => '2026-12-25']]]);

    $editor->assertSet('inspectorWidgetData.meta.phoneNumber', '0808 157 0192')
        ->set(businessRowField($editor, 'closedDates', 'date'), '2027-01-01')
        ->set('inspectorWidgetData.meta.phoneNumber', '01632 960001')
        ->call('saveInspectorWidget')
        ->assertHasNoErrors();

    expect(data_get($widget->refresh()->meta, 'closedDates'))->toBe([['date' => '2027-01-01']])
        ->and(data_get($widget->meta, 'phoneNumber'))->toBe('01632 960001');
});

it('names the time zone in use beside the hours, and links to where it is chosen', function (?string $timezone, string $hint, string $link): void {
    [$editor] = businessOpenedSection(WidgetComponentEnum::EmergencyAvailabilityBanner, [], $timezone);

    $editor->assertSee($hint)->assertSeeHtml('/edit" target="_blank" rel="noopener"')->assertSee($link);
})->with([
    'chosen' => ['America/New_York', 'time zone, America/New York.', 'Change time zone'],
    'not chosen' => [null, 'This site has no time zone', 'Choose a time zone'],
]);

it('offers the forms of the site being edited, and keeps a chosen form that is gone', function (): void {
    $catalogue = Mockery::mock(FormCatalogue::class);
    $catalogue->shouldReceive('forms')->andReturnUsing(static fn (?int $siteId): array => $siteId === null ? [] : [
        new FormReferenceData(id: 1, key: 'ask-for-a-price', name: 'Ask us for site ' . $siteId, siteId: $siteId),
    ]);
    app()->instance(FormCatalogue::class, $catalogue);

    [$editor] = businessOpenedSection(WidgetComponentEnum::QuotePathStepper, ['variant' => 'form', 'form_handle' => 'an-old-form']);

    $editor->assertSee('Ask us for site ' . Site::query()->latest('id')->firstOrFail()->id)
        ->assertSeeHtml('value="ask-for-a-price"')
        ->assertSeeHtml('value="an-old-form"');
});

it('shows at most six fields of a section at first, and no name twice', function (WidgetComponentEnum $component): void {
    // Bug caught: the hero's panel was 2,400 pixels long, with two groups named Look and two named Picture.
    expect(WidgetFormRules::broken(businessOpenedSection($component, ['heading' => 'Heading'])[0]->instance()))->toBe([]);
})->with(WidgetComponentEnum::cases());

it('keeps the photograph of the opening in the panel, also while there is none', function (): void {
    // Bug caught: a new opening whose photograph nobody could choose, because the panel took it for a general field.
    [$editor] = businessOpenedSection(WidgetComponentEnum::Hero, ['heading' => 'Heading']);

    $group = static fn (string $name): string => '~group-name">\s*' . preg_quote(__('capell-layout-builder::generic.' . $name), '~') . '\s*<~';

    expect($editor->html())->toMatch($group('inspector_picture'))->not->toMatch($group('inspector_buttons'));
});
