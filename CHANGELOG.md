# Changelog

All notable changes to `capell-app/theme-business` will be documented in this file.

## Unreleased

- The heading beside the first picture, and every other widget of Foundation, starts on one line with the logo and the text of the page. It started up to 56 pixels further left.
- A long email or web address in the footer goes onto the next line after an @, a dot or a slash. It ran into the column beside it, or off a narrow phone.
- A footer link of two lines has the same space below its heading as a link of one line.
- The footer keeps its opening hours beside the links on a window just over 1024 px wide.
- A long word in the first heading breaks onto the next line. It ran into the picture.
- Two dark sections beside each other have a line between them.
- The picture in the top section takes half the row on wide screens, and the footer has room for three groups of links beside the opening hours.
- Before and after pictures stand on the dark band.
- The sample home page has a shorter heading, and its footer a third group of links.
- The form of a section shows its words, buttons and picture first. Style is under **Look**. Reviews, promises, the way back, and the phone and email of the quote section each have a group of their own that says what it holds.
- Page widgets take Business's own colours, so they can be read in light and dark.
- Links in a page's text can be read in the After Hours look.
- The Spacing choice in Theme Studio works again: "compact" and "airy" change the room between sections.
- Show each job as a tile with its picture and price that leads to its own page: choose **Tiles with a picture** in the price guide. A job without a picture is a tile of words.
- Put your quote form on the page: choose **Form beside the steps** in **How to get a quote**, and pick a form. Update Form Builder as well: older versions list no forms. Without Form Builder the section shows your steps, phone number and email.
- On phones, **Call** and your quote button stay at the bottom of the screen. They use the number and link your site already has, and nothing shows when there are none.
- The top section can link back to the page above it.
- A page's title and text start where the sections start, and the title has the full width beside a picture.
- The sample site has a page for each of its six jobs, a contact page with a form, and a footer with phone, address, hours and areas. Its pictures are photographs under a free licence, recorded in `demo-assets.json`.
- A picture that you upload or link for the top section takes the place of the one from the sample. Before, only a picture from the media library did.
- A footer that a layout fills in ends with the year and your company's name, unless your own line already says it.
- Footer links are 44 px tall, so they are easy to tap. The demo wording has no em dashes.
- Four reviews stand two by two. The fourth stood alone on a row.
- Demo pages are named by their own title. The site name stood in every page title, and Capell adds it to the browser title already.
- The demo pages for no results and a quote speak to the visitor. They described the demo.
- Every page shows the site's own name, logo, menus, footer text, contact details and social links. The header and footer no longer name the sample company, and no longer say "Licensed and insured" for you. A block without entries is left out.
- The theme's own styles work as soon as it is applied, without building the front end again, and the site's own stylesheet stays linked.
- The logo suits the colour behind it. On a dark header or footer your inverted logo is shown. Without one, the ordinary logo stands on a white plate.
- Requires Theme Foundation 1.0.66 or later, which has a class this theme uses.
- The menu works again. The phone menu stood as plain text beside the wide-screen menu, and opening it broke the header. Now a wide screen shows one menu and a phone shows one button, and a menu item with pages under it opens by mouse, keyboard and touch.
- **Opening hours and promises** takes the place of the "We are open now" bar. It says open or closed by the hours you fill in and your site's time zone, and shows your price promise, guarantee and insurance beside it. It never says open without hours. A site without a time zone shows the hours only, and the form links to where you choose one. Your phone number shows there only when the page has it nowhere else.
- The links of the demo work on a site that stands under a path, such as `example.test/shop`, and in each language. They led to the root of the domain, where there was no page. A demo that is installed already keeps its old links; install the demo on a new site to get the new ones.
- Running the demo again keeps what you changed. Each site now has demo sections of its own, so an edit on one site no longer shows on another, and a second run refreshes only the sections, pages and layouts that nobody has touched. At its end the command says how many it left alone. Demos installed before this version stay as they are.
- Add the dates you are closed, such as Christmas Day, and the page says **Closed today** on them.
- Every section of this theme has its own fields in the visual editor. Before, only a title and text that these sections never showed could be edited there.
- New section: **Questions people ask**. The price guide can show your jobs with a price beside each, the hero shows your review score, and **How to get a quote** can close the page with your contact details.
- Before-and-after photos fit one screen, stand beside each other and can be dragged again.
- Buttons and stars are amber in the Daytime look. The colour was too pale for white, so every site showed the text colour instead.
- A section you filled in before this version can still be saved. The new limits apply to what you change.
- A section shows only what you filled in. Words such as "insured" or "within the hour" no longer appear by themselves.
- The sample pages link to each other instead of to your own home page, and their wording is mended.
- Requires Theme Foundation 1.0.66 and Layout Builder 1.0.67 or later, which have files this theme uses.

### Upgrade note: your header and footer now come from your site

- The header and footer show your site's own logo, menus and contact details. If you added your own menu or contact block to the header or footer in Layout Builder, both now appear. Remove your block to show them once.
- On your own pages these class names are gone: `.rco-header` and `.rco-footer`, and every name that begins with them, such as `.rco-header-links` and `.rco-footer-columns`. If your own styles use them, use `.rco-site-header` and `.rco-site-footer` instead. Pages of the theme's demo keep the old names.
- If your project has its own copy of the theme's `business-header` or `business-footer` view, it keeps working and keeps its old look. Compare it with the new view to get your own logo and menus there.
- Update with `composer update capell-app/theme-business --with-all-dependencies`, so the matching Foundation comes with it. Then run `php artisan capell:upgrade`, which also clears the stored copies of your pages.

### Upgrade note: a bar set to "open"

A bar you set to **open** shows nothing about opening until you fill in your hours, because the choice alone could be wrong at night. **After hours** and **closed** still show. A phone number in that bar still shows when the page has it nowhere else, and it now has its own field.
