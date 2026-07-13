# Business

<!-- prettier-ignore-start -->

## What This Plugin Adds

Business is an **Available**, **No schema impact** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-business` and extends these surfaces: frontend.

Business is a conversion-led theme for quote-driven trades and local-service businesses: state-driven emergency-availability urgency, before/after proof, and a clear path to a quote.

After install, admins can select the theme through the core theme management surface. Editors keep using normal Capell content workflows while the package controls public presentation.

Status details:

- Status: Available
- Tier: premium
- Bundle: themes
- Composer package: `capell-app/theme-business`
- Namespace: `Capell\ThemeBusiness`
- Theme key: `business`

## Why It Matters

**For developers:** The package gives developers package-owned service providers, Actions, and Blade views instead of pushing this behaviour into core or application code.

**For teams:** Conversion-first theme for plumbers, electricians, and local-service trades.

## Screens And Workflow

Screenshot contract: `docs/screenshots.json`.

![Business Homepage](docs/screenshots/business-homepage.png)

![Business Directory](docs/screenshots/business-directory.png)

- Business Homepage (frontend, required).
- Business Homepage - Tablet (frontend, optional).
- Business Homepage - Mobile (frontend, optional).
- Business Directory (frontend, required).
- Business Directory - Tablet (frontend, optional).
- Business Directory - Mobile (frontend, optional).
- Business Detail (frontend, required).
- Business Detail - Tablet (frontend, optional).
- Business Detail - Mobile (frontend, optional).
- Business Contact form (frontend, optional).
- Business Contact form - Tablet (frontend, optional).
- Business Contact form - Mobile (frontend, optional).
- Business Empty state (frontend, optional).
- Business Empty state - Tablet (frontend, optional).
- Business Empty state - Mobile (frontend, optional).
- Business 404 (frontend, optional).
- Business 404 - Tablet (frontend, optional).
- Business 404 - Mobile (frontend, optional).
- Business Get started (frontend, required).
- Business Get started - Tablet (frontend, optional).
- Business Get started - Mobile (frontend, optional).

## Technical Shape

- Service providers: `Capell\ThemeBusiness\BusinessThemeServiceProvider`.
- Actions: `InstallBusinessThemeDemoAction`.
- Command signatures: `capell:theme-business-demo`.
- Console command classes: `BusinessDemoCommand`.
- Manifest contributions: `admin-page: Capell\ThemeBusiness\Manifest\ThemeManagementPageContribution`.
- Health checks: `Capell\ThemeBusiness\Health\ThemeBusinessHealthCheck`.
- Blade views: `packages/theme-business/resources/views/components/blog-tips-rail.blade.php`, `packages/theme-business/resources/views/components/quote-request-path.blade.php`, `packages/theme-business/resources/views/widget/accreditation-insurance-strips.blade.php`, `packages/theme-business/resources/views/widget/before-after-comparison.blade.php`, `packages/theme-business/resources/views/widget/emergency-availability-banner.blade.php`, `packages/theme-business/resources/views/widget/pricing-guide-table.blade.php`, `packages/theme-business/resources/views/widget/quote-path-stepper.blade.php`, `packages/theme-business/resources/views/widget/review-proof-wall.blade.php`, `packages/theme-business/resources/views/widget/service-area-map-grid.blade.php`, `packages/theme-business/resources/views/widget/team-on-the-road-cards.blade.php`.
- Cache tags: `theme-business`.

## Data Model

This theme has no schema impact. It relies on core Capell site, page, locale, and theme records instead of declaring package-owned tables.

## Install Impact

- Admin navigation: contributes admin extension points through `capell.json`.
- Permissions: none declared in `capell.json`.
- Public routes: none detected in package route files.
- Database changes: no package migrations declared.
- Settings: no package settings declared.
- Queues or schedules: none detected in standard package paths.
- Cache tags: `theme-business`.
- Commands: `capell:theme-business-demo`.

## Common Pitfalls

- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Keep `composer.json`, `composer.local.json`, `capell.json`, docs, screenshots, and tests aligned when the package surface changes.

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Background work does not run | Queue worker or scheduled command is not active | Check package jobs, commands, and host scheduler configuration | Start the queue or scheduler, then run the focused command or package test |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Quick Start

1. Install the package: `composer require capell-app/theme-business`.
2. Run the required setup: `php artisan capell:theme-business-demo`.
3. Verify the package provider is registered and the related frontend, command, or extension point is active.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Screenshot contract](docs/screenshots.json)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Theme Foundation](../theme-foundation/README.md), [Layout Builder](../layout-builder/README.md), [Blog](../blog/README.md), [Bookings](../bookings/README.md), [Form Builder](../form-builder/README.md).
- Focused tests: `vendor/bin/pest packages/theme-business/tests --configuration=phpunit.xml`.

<!-- prettier-ignore-end -->
