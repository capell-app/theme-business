<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Models\Layout;
use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Support\LayoutContainerVisibility;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class BusinessFooter extends Component
{
    public readonly ?Layout $layout;

    public readonly string $brand;

    public readonly string $summary;

    /** @var list<array<array-key, mixed>> */
    public readonly array $columns;

    public readonly bool $hasFooterWidgets;

    public function __construct()
    {
        $this->layout = Frontend::layout();
        // A container the editor hid renders nothing, its navigation or footer data included.
        $containers = LayoutContainerVisibility::visible($this->layout?->containers);
        $footerWidgets = data_get($containers, 'footer.widgets', []);
        $footer = data_get($containers, 'footer.meta.footer', []);
        $footer = is_array($footer) ? $footer : [];
        $columns = data_get($footer, 'columns', data_get($footer, 'items', []));

        $this->brand = self::stringValue(
            data_get($footer, 'brand', __('capell-theme-business::sections.navigation.brand')),
        );
        $this->summary = self::stringValue(
            data_get($footer, 'summary', __('capell-theme-business::sections.footer.summary')),
        );
        $this->columns = self::columns(is_array($columns) ? $columns : []);
        $this->hasFooterWidgets = is_array($footerWidgets) && $footerWidgets !== [];
    }

    public function render(): View
    {
        return view('capell-theme-business::components.business-footer');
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
