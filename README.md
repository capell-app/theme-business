# Business

<!-- prettier-ignore-start -->

## What This Plugin Adds

Business is an **Available**, **No schema impact** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-business` and extends these surfaces: frontend.

Theme Business provides a Blade presentation for quote-led local services with emergency availability, before-and-after proof, pricing guidance, reviews, service areas, and quote steps.

Use Preview Business on existing content before Apply Business, which changes the selected site's public design; reapply its previous theme to restore that selection. Shared Theme Studio settings saves can affect public pages. For fictional demo content, name a disposable target with --sites and review --url and --languages; unscoped setup refuses existing sites, scoped repeats preserve site configuration unless --force deliberately replaces its theme, enabled state, requested site translations and domains, while demo pages, widgets and demo layouts are rewritten on scoped repeats.

Status details:

- Status: Available
- Tier: premium
- Bundle: themes
- Composer package: `capell-app/theme-business`
- Namespace: `Capell\ThemeBusiness`
- Theme key: `business`

## Why It Matters

**For developers:** The provider extends the Foundation default theme, registers layout-native widget renderables, and checks optional Blog, Bookings, and Form Builder integrations behind support classes.

**For teams:** Trades and local-service teams get a clear public path from service proof and availability to a quote request, while editors keep normal Capell content workflows.

## Screens And Workflow

Screenshot contract: `docs/screenshots.json`.

![Business Homepage](docs/screenshots/business-homepage.webp)

![Business Directory](docs/screenshots/business-directory.webp)

Desktop, tablet, and mobile variants remain defined in the screenshot contract; this list groups them by workflow.

- Business Homepage (frontend, required evidence).
- Business Directory (frontend, required evidence).
- Business Detail (frontend, required evidence).
- Business Contact form (frontend, supplementary evidence).
- Business Empty state (frontend, supplementary evidence).
- Business 404 (frontend, supplementary evidence).
- Business Get started (frontend, required evidence).

## Technical Shape

### Service providers

- `Capell\ThemeBusiness\BusinessThemeServiceProvider`
- `Capell\ThemeBusiness\Providers\ConsoleServiceProvider`

### Actions

- `InstallBusinessThemeDemoAction`

### Command signatures

- `capell:theme-business-demo`

### Console command classes

- `BusinessDemoCommand`

### Manifest contributions

- `admin-page: Capell\ThemeBusiness\Manifest\ThemeManagementPageContribution`

### Health checks

- `Capell\ThemeBusiness\Health\ThemeBusinessHealthCheck`

### Blade views

- `packages/theme-business/resources/views/components/blog-tips-rail.blade.php`
- `packages/theme-business/resources/views/components/business-footer.blade.php`
- `packages/theme-business/resources/views/components/business-header.blade.php`
- `packages/theme-business/resources/views/components/quote-request-path.blade.php`
- `packages/theme-business/resources/views/widget/accreditation-insurance-strips.blade.php`
- `packages/theme-business/resources/views/widget/before-after-comparison.blade.php`
- `packages/theme-business/resources/views/widget/emergency-availability-banner.blade.php`
- `packages/theme-business/resources/views/widget/pricing-guide-table.blade.php`
- `packages/theme-business/resources/views/widget/quote-path-stepper.blade.php`
- `packages/theme-business/resources/views/widget/review-proof-wall.blade.php`
- `packages/theme-business/resources/views/widget/service-area-map-grid.blade.php`
- `packages/theme-business/resources/views/widget/team-on-the-road-cards.blade.php`

### Cache tags

- `theme-business`


## Data Model

This theme has no schema impact. It relies on core Capell site, page, locale, and theme records instead of declaring package-owned tables.

## Install Impact

- Required packages: `capell-app/core`, `capell-app/theme-foundation`, `capell-app/frontend`, `capell-app/layout-builder`.
- Admin navigation: declares `admin-page: ThemeManagementPageContribution`; each Filament page or resource controls its own navigation visibility.
- Admin/editor extensions: none declared.
- Permissions: no package permission declarations or Shield gates detected; host access rules still apply.
- Public routes: none declared.
- Database changes: no package migrations declared.
- Config: no package config files.
- Settings: no package settings declared.
- Queues or schedules: none declared.
- Cache tags: `theme-business`.
- Commands: `capell:theme-business-demo`.

## Common Pitfalls

- Keep required Capell packages on compatible v4 releases: `capell-app/core`, `capell-app/theme-foundation`, `capell-app/frontend`, `capell-app/layout-builder`.
- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Custom write integrations must preserve invalidation for `theme-business` cache tags.

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Quick Start

1. Install the package: `composer require capell-app/theme-business`.
2. See it working on a disposable site: run `php artisan capell:theme-business-demo --sites="Theme demo"`. Choose a new site name for your demo; keep customer sites for the Preview → Apply workflow above.
3. Run `php artisan list` and verify the package command signatures are registered.

## Upgrading

No manual steps between minor versions.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Troubleshooting](#troubleshooting)
- [Screenshot contract](docs/screenshots.json)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Theme Foundation](../theme-foundation/README.md), [Layout Builder](../layout-builder/README.md), [Blog](../blog/README.md), [Bookings](../bookings/README.md), [Form Builder](../form-builder/README.md).

<!-- prettier-ignore-end -->
