<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Models\Layout;
use Capell\FoundationTheme\Support\LayoutChromeContent;
use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Support\LayoutContainerVisibility;
use Capell\ThemeBusiness\Support\OpeningHours;
use Capell\ThemeBusiness\Support\WidgetContent;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * The footer of a layout that carries its own footer content, as the demo
 * layouts do. Every other page shows the site's own details and menus.
 */
final class BusinessFooter extends Component
{
    public readonly bool $showsSiteDetails;

    public readonly string $brand;

    public readonly string $summary;

    /** @var list<array<array-key, mixed>> */
    public readonly array $columns;

    public readonly string $phoneNumber;

    public readonly string $emailAddress;

    /** @var list<string> */
    public readonly array $addressLines;

    /** @var list<array{days: string, hours: string}> */
    public readonly array $week;

    /** @var list<string> the names of the places the business works in */
    public readonly array $areas;

    public readonly string $areasLabel;

    public readonly string $legal;

    /** The year and the company's name. Empty without a name, or when the owner's own line already says it. */
    public readonly string $copyright;

    /** @deprecated Read only by copies of this theme's footer view published before 1.0.66. */
    public readonly ?Layout $layout;

    /** @deprecated Read only by copies of this theme's footer view published before 1.0.66. */
    public readonly bool $hasFooterWidgets;

    public function __construct()
    {
        $this->layout = Frontend::layout();
        $this->hasFooterWidgets = filled(data_get(LayoutContainerVisibility::visible($this->layout?->containers), 'footer.widgets'));

        $footer = LayoutChromeContent::footer($this->layout);
        $columns = data_get($footer, 'columns', data_get($footer, 'items', []));

        $this->showsSiteDetails = $footer === [];

        // The theme's own view leaves this to Foundation's footer; a published copy prints the name.
        if ($this->showsSiteDetails) {
            $site = Frontend::site();
            $footer = ['brand' => data_get($site, 'translation.title', $site?->name)];
        }

        $this->brand = self::stringValue(data_get($footer, 'brand'));
        $this->summary = self::stringValue(data_get($footer, 'summary'));
        $this->columns = self::columns(is_array($columns) ? $columns : []);
        $this->phoneNumber = self::stringValue(data_get($footer, 'phoneNumber'));
        $this->emailAddress = self::stringValue(data_get($footer, 'emailAddress'));
        $this->addressLines = array_values(array_filter(array_map(trim(...), explode("\n", self::stringValue(data_get($footer, 'address'))))));
        $this->week = OpeningHours::from(data_get($footer, 'hours'), null)->week('ddd');
        $this->areas = array_map(
            static fn (array $area): string => WidgetContent::text($area['name'] ?? null),
            WidgetContent::rows(data_get($footer, 'areas'), 'name'),
        );
        $this->areasLabel = self::stringValue(data_get($footer, 'areasLabel'));
        $this->legal = self::stringValue(data_get($footer, 'legal'));
        $this->copyright = self::copyright($this->brand, $this->legal);
    }

    public function render(): View
    {
        return view('capell-theme-business::components.business-footer');
    }

    private static function copyright(string $brand, string $legal): string
    {
        $site = Frontend::site();
        $name = trim($brand) ?: WidgetContent::text(data_get($site, 'translation.title')) ?: WidgetContent::text($site?->name);

        return $name === '' || preg_match('/©|\bcopyright\b/iu', $legal) === 1
            ? ''
            : (string) __('capell-theme-foundation::generic.copyright_notice', ['year' => date('Y'), 'name' => $name]);
    }

    private static function stringValue(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value) || is_bool($value)) {
            return (string) $value;
        }

        return '';
    }

    /**
     * @param  array<array-key, mixed>  $columns
     * @return list<array<array-key, mixed>>
     */
    private static function columns(array $columns): array
    {
        $normalized = [];

        foreach ($columns as $column) {
            if (! is_array($column)) {
                continue;
            }

            $normalized[] = $column;
        }

        return $normalized;
    }
}
