<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Models\Layout;
use Capell\Core\Support\Security\PublicUrlSanitizer;
use Capell\FoundationTheme\Support\LayoutChromeContent;
use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Support\LayoutContainerVisibility;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * The header of a layout that carries its own navigation, as the demo layouts
 * do. Every other page shows the site's own name, logo and menu.
 */
final class BusinessHeader extends Component
{
    public readonly bool $showsSiteDetails;

    public readonly string $brand;

    public readonly string $mark;

    public readonly string $homeUrl;

    public readonly string $ctaLabel;

    public readonly string $ctaUrl;

    public readonly string $phoneNumber;

    /** @var list<array{label: string, url: string|null, active: bool, children: list<array{label: string, url: string|null, active: bool}>}> */
    public readonly array $items;

    /** @deprecated Read only by copies of this theme's header view published before 1.0.66. */
    public readonly ?Layout $layout;

    /** @deprecated Read only by copies of this theme's header view published before 1.0.66. */
    public readonly bool $hasHeaderWidgets;

    public function __construct()
    {
        $this->layout = Frontend::layout();
        $this->hasHeaderWidgets = filled(data_get(LayoutContainerVisibility::visible($this->layout?->containers), 'header.widgets'));

        $navigation = LayoutChromeContent::navigation($this->layout);
        $currentPath = '/' . ltrim(request()->path(), '/');

        $this->showsSiteDetails = $navigation === [];

        // The theme's own view leaves this to Foundation's header; a published copy prints these.
        if ($this->showsSiteDetails) {
            $site = Frontend::site();
            $navigation = ['brand' => data_get($site, 'translation.title', $site?->name), 'homeUrl' => $site?->siteDomain?->url];
        }

        $this->brand = self::stringValue(data_get($navigation, 'brand'));
        $this->mark = self::stringValue(data_get($navigation, 'mark'));
        $this->homeUrl = PublicUrlSanitizer::sanitize(data_get($navigation, 'homeUrl')) ?? '/';
        $this->ctaUrl = PublicUrlSanitizer::sanitize(data_get($navigation, 'ctaUrl')) ?? '';
        $this->ctaLabel = $this->ctaUrl === '' ? '' : self::stringValue(data_get($navigation, 'ctaLabel'));
        $this->phoneNumber = self::stringValue(data_get($navigation, 'phoneNumber'));
        $this->items = self::navigationItems(data_get($navigation, 'items'), $currentPath);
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

    /**
     * An item needs a label and a safe address, or pages under it that have both.
     *
     * @return list<array{label: string, url: string|null, active: bool, children: list<array{label: string, url: string|null, active: bool}>}>
     */
    private static function navigationItems(mixed $items, string $currentPath): array
    {
        $normalized = [];

        foreach (is_array($items) ? $items : [] as $item) {
            $link = self::navigationLink($item, $currentPath);
            $children = [];

            foreach (is_array($item) && is_array($item['children'] ?? null) ? $item['children'] : [] as $child) {
                $childLink = self::navigationLink($child, $currentPath);

                if ($childLink['label'] !== '' && $childLink['url'] !== null) {
                    $children[] = $childLink;
                }
            }

            if ($link['label'] !== '' && ($link['url'] !== null || $children !== [])) {
                $normalized[] = [...$link, 'children' => $children];
            }
        }

        return $normalized;
    }

    /** @return array{label: string, url: string|null, active: bool} */
    private static function navigationLink(mixed $item, string $currentPath): array
    {
        $url = PublicUrlSanitizer::sanitize(data_get($item, 'url'));
        $path = parse_url((string) $url, PHP_URL_PATH);
        $path = is_string($path) ? rtrim($path, '/') : '';

        return [
            'label' => self::stringValue(data_get($item, 'label')),
            'url' => $url,
            // A link to a part of a page is not that page, so it is never marked as the current one.
            'active' => $path !== '' && $path === rtrim($currentPath, '/') && ! str_contains((string) $url, '#'),
        ];
    }
}
