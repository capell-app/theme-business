# Trades and Local Services

<!-- prettier-ignore-start -->

Customers who find you on a phone see your number in the header and a Call button under your heading. A strip below shows if you're open now, with today's hours, next to your promises on price and insurance. It's a ready-made website look for a plumber, electrician or any trade that lives by the phone.

Fill in your days and times once, and the strip says open or closed by your site's time zone. A promise you leave empty is not shown. Further down there's room for jobs with guide prices, for common questions, and for the areas you cover, up to 50 of them by name, with no map. Before-and-after photo pairs have a divider visitors can drag across. Reviews are ones you copy in yourself, as it can't pull them from a review site.

If you have Form Builder or Bookings, the quote section shows the form you pick, or a button to your booking page. Otherwise it shows your phone number and email.

Both looks use the same style of lettering. One is light with amber touches, and the other is the near-black After Hours look for emergency and out-of-hours work. In either, a customer with a burst pipe sees your number and taps Call.

- **Price and availability:** Check current availability and price on the [Capell Marketplace listing](https://capell.app/marketplace/extensions/theme-business).
- **Licence:** Published under MIT in `composer.json`.
- **Requires:** `PHP ^8.4`, `capell-app/core ^1.0.87`, `capell-app/theme-foundation ^1.0.66`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0.67`.
- **Install:** `composer require capell-app/theme-business`.

## Quick Start

1. Install the package: `composer require capell-app/theme-business`.
2. See it working on a disposable site: run `php artisan capell:theme-business-demo --sites="Theme demo"`. Choose a new site name so the demo never touches a customer site.
3. Run `php artisan list` and verify the package command signatures are registered.

## For Developers

The provider extends the Foundation default theme, registers layout-native widget renderables, and checks optional Blog, Bookings, and Form Builder integrations behind support classes.

## Configure

- **Commands:** `php artisan capell:theme-business-demo`.

## Limits And Pitfalls

- Install the required Capell packages at the versions in `composer.json`: `capell-app/core ^1.0.87`, `capell-app/theme-foundation ^1.0.66`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0.67`.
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

Read [CHANGELOG.md](CHANGELOG.md) before upgrading.

### Unreleased: Upgrade note: your header and footer now come from your site

- The header and footer show your site's own logo, menus and contact details. If you added your own menu or contact block to the header or footer in Layout Builder, both now appear. Remove your block to show them once.
- On your own pages these class names are gone: `.rco-header` and `.rco-footer`, and every name that begins with them, such as `.rco-header-links` and `.rco-footer-columns`. If your own styles use them, use `.rco-site-header` and `.rco-site-footer` instead. Pages of the theme's demo keep the old names.
- If your project has its own copy of the theme's `business-header` or `business-footer` view, it keeps working and keeps its old look. Compare it with the new view to get your own logo and menus there.
- Update with `composer update capell-app/theme-business --with-all-dependencies`, so the matching Foundation comes with it. Then run `php artisan capell:upgrade`, which also clears the stored copies of your pages.

### Unreleased: Upgrade note: a bar set to "open"

A bar you set to **open** shows nothing about opening until you fill in your hours, because the choice alone could be wrong at night. **After hours** and **closed** still show. A phone number in that bar still shows when the page has it nowhere else, and it now has its own field.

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
