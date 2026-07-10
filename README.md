# Business Theme

## What This Extension Adds

Business is a Premium Capell theme with no schema impact for quote-driven trades and local-service businesses. It extends Foundation (default) and registers the business theme key.

- Composer package: **capell-app/theme-business**
- Namespace: **Capell\ThemeBusiness**
- Provider: **Capell\ThemeBusiness\BusinessThemeServiceProvider**
- Required packages: Core, Foundation Theme, Frontend, and Layout Builder
- Optional integrations: Blog and Form Builder

The package adds a Theme Studio definition, public presentation, widgets, and Layout Builder containers. It has no package migrations, settings migrations, or setup command.

## Screens And Workflow

Screenshot contract: [docs/screenshots.json](docs/screenshots.json).

The Rapid Response Plumbing & Electrical demo covers the homepage, service directory, job detail, contact page, and desktop/tablet/mobile states.

## Technical Shape

- Theme key: business; extends Foundation (default).
- Demo command: **capell:theme-business-demo**.
- The provider registers the public definition, widgets, header/footer chrome, and Layout Builder containers.
- It uses Foundation-native layouts and shared Layout Builder rendering rather than a package-owned renderer.
- Cache tag: **theme-business**.

## Install Impact

Business uses Capell site, page, locale, theme, and Layout Builder records; it owns no database tables or routes. Composer installs all hard dependencies. Blog and Form Builder are available when installed but are not required for the theme to render.

## Quick Start

~~~bash
composer require capell-app/theme-business
php artisan capell:theme-business-demo
~~~

The demo command accepts **--url**, comma-separated **--languages**, comma-separated **--sites**, and **--force**. It seeds the Rapid Response Plumbing & Electrical content.

Then open **System → Themes**, create Business, preview it for the intended site/page/preset, and apply it globally or to selected sites.

## Public Output Boundary

Business extends Foundation instead of replacing Capell’s public rendering path. Keep customisation in the theme definition, Foundation token surface, Layout Builder areas, and package views.

Public Blade and cached HTML must not expose editor controls, authoring markers, model IDs, field paths, permissions, package internals, or signed editor URLs. Public views receive hydrated render data rather than querying or lazy-loading models.

## Troubleshooting

| Symptom | Check | Fix |
| --- | --- | --- |
| Business is missing from **System → Themes** | Confirm Composer installation and package discovery | Refresh Composer autoload, clear host caches, and confirm the provider is registered |
| Demo pages are missing | Check the command URL, sites, and languages | Re-run the demo command with the intended options; use **--force** only when replacement is intended |
| Blog or enquiry surfaces are unavailable | Check whether Blog or Form Builder is installed | Install the optional package or use the theme fallback presentation |
| Public output includes editor state | Run package public-output tests and inspect public views | Move data loading out of Blade and preserve anonymous-safe output |

## Verification And Next Steps

- [Overview](docs/overview.md)
- [Screenshot contract](docs/screenshots.json)
- [Marketplace assets](docs/assets/marketplace/)
- Focused tests: **vendor/bin/pest packages/theme-business/tests --configuration=phpunit.xml**
- Related package: [Foundation Theme](../theme-foundation/README.md)
