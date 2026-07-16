<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Models\Layout;
use Capell\Frontend\Facades\Frontend;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class BusinessFooter extends Component
{
    public readonly ?Layout $layout;

    public readonly string $brand;

    public readonly string $summary;

    /** @var list<array<string, mixed>> */
    public readonly array $columns;

    public readonly bool $hasFooterWidgets;

    public function __construct()
    {
        $this->layout = Frontend::layout();
        $footerWidgets = data_get($this->layout?->containers, 'footer.widgets', []);
        $footer = data_get($this->layout?->containers, 'footer.meta.footer', []);
        $footer = is_array($footer) ? $footer : [];
        $columns = data_get($footer, 'columns', data_get($footer, 'items', []));

        $this->brand = (string) data_get($footer, 'brand', __('capell-theme-business::sections.navigation.brand'));
        $this->summary = (string) data_get($footer, 'summary', __('capell-theme-business::sections.footer.summary'));
        $this->columns = collect(is_array($columns) ? $columns : [])
            ->filter(static fn (mixed $column): bool => is_array($column))
            ->values()
            ->all();
        $this->hasFooterWidgets = is_array($footerWidgets) && $footerWidgets !== [];
    }

    public function render(): View
    {
        return view('capell-theme-business::components.business-footer');
    }
}
