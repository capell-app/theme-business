<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Support\Interceptors\Themes;

use Capell\Core\Contracts\ModelInterceptors\ThemeInterceptorInterface;
use Capell\Core\Models\Theme;

/**
 * Sets Business's default header/footer chrome on its own `Theme` row.
 *
 * Registered scoped to `BusinessThemeServiceProvider::THEME_KEY`, mirroring
 * `Capell\ThemePlatform\Support\Interceptors\Themes\PlatformThemeInterceptor`.
 * Both component identifiers resolve through the class-component namespace
 * registered by BusinessThemeServiceProvider. Their data comes from the
 * hydrated Layout Builder header/footer container metadata.
 */
final class BusinessThemeInterceptor implements ThemeInterceptorInterface
{
    public const string HEADER = 'capell-theme-business::business-header';

    public const string FOOTER = 'capell-theme-business::business-footer';

    public function beforeCreate(array $data): array
    {
        if (! isset($data['meta']) || ! is_array($data['meta'])) {
            $data['meta'] = [];
        }

        $data['meta'] = array_merge([
            'header_file' => self::HEADER,
            'footer_file' => self::FOOTER,
        ], $data['meta']);

        return $data;
    }

    public function afterCreated(Theme $theme, array $data): void {}
}
