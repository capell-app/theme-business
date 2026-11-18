# Trades and Local Services

<!-- prettier-ignore-start -->

Customers who find you on a phone see your number near the top of the homepage. A banner there says you're open now, on call after hours or closed, with a Call now button once you've added your number. It's a ready-made website look for a plumber, electrician or any trade that lives by the phone.

The banner is a block of its own, and the sample homepage puts it just below your heading. You pick which message it shows, and it stays until you change it. Further down there's room to list the areas you cover by name, up to 50 of them, with no map. Before-and-after photo pairs have a divider visitors can drag across to compare the job. Reviews are ones you copy in yourself, as it can't pull them from a review site.

If you have Form Builder or Bookings, the quote section shows a button to the form or booking page you choose, where customers ask for a quote or book. Otherwise it shows your phone number and email.

Both looks use the same style of lettering. One is light with amber touches, and the other is the near-black After Hours look for emergency and out-of-hours work. In either, a customer with a burst pipe sees your number and taps Call now.

- **Price and availability:** Check current availability and price on the [Capell Marketplace listing](https://capell.app/extensions/theme-business).
- **Licence:** Check the licence terms on the [Capell Marketplace listing](https://capell.app/extensions/theme-business).
- **Requires:** `PHP ^8.4`, `capell-app/core ^1.0.72`, `capell-app/theme-foundation ^1.0`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0`.
- **Install:** `composer require capell-app/theme-business`.

## Quick Start

1. Install the package: `composer require capell-app/theme-business`.
2. See it working on a disposable site: run `php artisan capell:theme-business-demo --sites="Theme demo"`. Choose a new site name for your demo; keep customer sites for the Preview → Apply workflow above.
3. Run `php artisan list` and verify the package command signatures are registered.

## For Developers

The provider extends the Foundation default theme, registers layout-native widget renderables, and checks optional Blog, Bookings, and Form Builder integrations behind support classes.

## Configure

- **Commands:** `php artisan capell:theme-business-demo`.

## Limits And Pitfalls

- Install the required Capell packages at the versions in `composer.json`: `capell-app/core ^1.0.72`, `capell-app/theme-foundation ^1.0`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0`.
- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Custom write integrations must preserve invalidation for `theme-business` cache tags.

## Screens And Workflow

![Trades and Local Services Homepage](docs/screenshots/business-homepage.webp)

![Trades and Local Services Directory](docs/screenshots/business-directory.webp)

- Trades and Local Services Homepage (frontend).
- Trades and Local Services Directory (frontend).
- Trades and Local Services Detail (frontend).
- Trades and Local Services Contact form (frontend).
- Trades and Local Services Empty state (frontend).
- Trades and Local Services 404 (frontend).
- Trades and Local Services Get started (frontend).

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

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Upgrading

No manual steps between minor versions.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Troubleshooting](#troubleshooting)
- [Developer reference](docs/reference.md)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Foundation Theme](../theme-foundation/README.md), [Layout Builder](../layout-builder/README.md), [Blog](../blog/README.md), [Bookings](../bookings/README.md), [Form Builder](../form-builder/README.md).

<!-- prettier-ignore-end -->
