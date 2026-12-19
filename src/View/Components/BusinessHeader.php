<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Models\Layout;
use Capell\Core\Support\Security\PublicUrlSanitizer;
use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Support\LayoutContainerVisibility;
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
        // A container the editor hid renders nothing, its navigation or footer data included.
        $containers = LayoutContainerVisibility::visible($this->layout?->containers);
        $headerWidgets = data_get($containers, 'header.widgets', []);
        $navigation = data_get($containers, 'header.meta.navigation', []);
        $navigation = is_array($navigation) ? $navigation : [];
        $currentPath = '/' . ltrim(request()->path(), '/');

        $this->brand = self::stringValue(
            data_get($navigation, 'brand', __('capell-theme-business::sections.navigation.brand')),
        );
        $this->homeUrl = PublicUrlSanitizer::sanitize(data_get($navigation, 'homeUrl')) ?? '/';
        $this->ctaLabel = self::stringValue(
            data_get($navigation, 'ctaLabel', __('capell-theme-business::sections.navigation.cta')),
        );
        $this->ctaUrl = PublicUrlSanitizer::sanitize(data_get($navigation, 'ctaUrl')) ?? $this->homeUrl;
        $this->items = self::navigationItems(data_get($navigation, 'items'), $currentPath);
        $this->hasHeaderWidgets = is_array($headerWidgets) && $headerWidgets !== [];
    }

    public function render(): View
    {
        return view('capell-theme-business::components.business-header');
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

    /** @return list<array{label: string, url: string, active: bool}> */
    private static function navigationItems(mixed $items, string $currentPath): array
    {
        if (! is_array($items)) {
            return [];
        }

        $normalized = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $label = self::stringValue(data_get($item, 'label'));
            $url = PublicUrlSanitizer::sanitize(data_get($item, 'url'));

            if ($label === '' || $url === null) {
                continue;
            }

            $path = parse_url($url, PHP_URL_PATH);
            $normalizedPath = is_string($path) ? rtrim($path, '/') : '';
            $normalized[] = [
                'label' => $label,
                'url' => $url,
                'active' => $normalizedPath !== '' && $normalizedPath === rtrim($currentPath, '/'),
            ];
        }

        return $normalized;
    }
}
