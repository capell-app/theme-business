# Set up a trades and local services site

Use this theme for a trade or local service whose customers need to check availability and get in touch quickly.

## Install and preview

Use a new site name in a disposable Capell installation. Replace the example domain with a local domain you control.

```sh
composer require capell-app/theme-business
php artisan capell:theme-business-demo --sites="Business trial" --url="https://demo.test"
```

Open **Trades and Local Services** in theme management and preview the target site privately. Choose **Apply Trades and Local Services** when you are ready to change the public design. See [safe demo setup](../../theme-foundation/docs/demo-setup.md) before running the demo command against an existing site.

## Presets and page sections

Choose Daytime for the light preset or After Hours for a dark palette. In Layout Builder, put the availability banner near the opening heading and follow it with service areas, a before-and-after comparison and a quote section.

## Settings

Use Theme Studio for shared appearance controls. Set the availability label in its block and update it when your hours change. Link the quote section to the supported form or booking page when the corresponding package is installed. Check the contact fallback too.

## For your editor

Test the phone link on a mobile device. Replace the demo names, reviews, photos and credentials with details you can substantiate. Give the two comparison images descriptions that distinguish the original condition from the finished work.

## Extension points

Use the theme widgets in Layout Builder. Form Builder and Bookings own submissions and appointments, while the theme links visitors to their entry points. See the [editor overview](overview.admin.md) and [Packages changelog](../../../CHANGELOG.md).
