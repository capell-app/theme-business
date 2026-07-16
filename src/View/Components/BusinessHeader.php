<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Models\Layout;
use Capell\Frontend\Facades\Frontend;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class BusinessHeader extends Component
{
    public readonly ?Layout $layout;

    public readonly string $brand;

    public readonly string $homeUrl;

    public readonly string $ctaLabel;

    public readonly string $ctaUrl;

    /** @var list<array{label: string, url: string, active: bool}> */
    public readonly array $items;

    public readonly bool $hasHeaderWidgets;

    public function __construct()
    {
        $this->layout = Frontend::layout();
        $headerWidgets = data_get($this->layout?->containers, 'header.widgets', []);
        $navigation = data_get($this->layout?->containers, 'header.meta.navigation', []);
        $navigation = is_array($navigation) ? $navigation : [];
        $currentPath = '/' . ltrim(request()->path(), '/');

        $this->brand = (string) data_get($navigation, 'brand', __('capell-theme-business::sections.navigation.brand'));
        $this->homeUrl = (string) data_get($navigation, 'homeUrl', '/');
        $this->ctaLabel = (string) data_get($navigation, 'ctaLabel', __('capell-theme-business::sections.navigation.cta'));
        $this->ctaUrl = (string) data_get($navigation, 'ctaUrl', $this->homeUrl);
        $this->items = collect(data_get($navigation, 'items', []))
            ->filter(static fn (mixed $item): bool => is_array($item) && filled(data_get($item, 'label')) && filled(data_get($item, 'url')))
            ->map(static function (array $item) use ($currentPath): array {
                $url = (string) data_get($item, 'url');
                $path = parse_url($url, PHP_URL_PATH);
                $normalizedPath = is_string($path) ? rtrim($path, '/') : '';

                return [
                    'label' => (string) data_get($item, 'label'),
                    'url' => $url,
                    'active' => $normalizedPath !== '' && $normalizedPath === rtrim($currentPath, '/'),
                ];
            })
            ->values()
            ->all();
        $this->hasHeaderWidgets = is_array($headerWidgets) && $headerWidgets !== [];
    }

    public function render(): View
    {
        return view('capell-theme-business::components.business-header');
    }
}
