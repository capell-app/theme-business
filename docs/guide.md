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

Choose Daytime for the light preset or After Hours for a dark palette. In Layout Builder, put **Opening hours and promises** under the hero. Follow it with your prices, as a list or as **Tiles with a picture** that lead to a page for each job. Then add reviews, a before-and-after comparison and how a quote works, and close with the contact band.

## Settings

Use Theme Studio for shared appearance controls. Fill in your opening hours in **Opening hours and promises**. Whether you are open now follows from them and from the site's time zone. A site without a time zone shows the hours without saying open or closed. Without hours, the strip shows your promises only. Add the dates you are closed, and the page says “Closed today” on them. For a form on the page, choose **Form beside the steps** in **How to get a quote** and pick a form you made in Form Builder. Without Form Builder the section shows the steps, your phone number and your email address. On phones, **Call** and your quote button stay at the bottom of the screen. They use the phone number and quote link that your site or the page already has.

## For your editor

Test the phone link on a mobile device. Replace the demo names, reviews, photos and credentials with details you can substantiate. Give the two comparison images descriptions that distinguish the original condition from the finished work.

## Extension points

Use the theme widgets in Layout Builder. Form Builder and Bookings own submissions and appointments, while the theme shows the form you pick or links to its page. See the [editor overview](overview.admin.md).
