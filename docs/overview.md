# Business

<!-- prettier-ignore-start -->

A conversion-led theme for quote-driven trades and local-service businesses — plumbers, electricians, and anyone whose customer is deciding who to ring right now. Bold sans-serif headings, a cool slate-and-white palette, and a page order that runs urgency, proof, then quote.

![The Business homepage: a slim white header with the Capell logo, Home and Blog links, and dark-mode and search icons at the right. Below it, a very large bold sans-serif headline — "Rapid Response Plumbing & Electrical — Fast, licensed plumbing and electrical businesses" — over a smaller bold subheading and a two-line intro paragraph, all left-aligned on a pale blue-grey page. A light grey footer carries the wordmark, a contact email, a Blog link, and a Sitemap link.](screenshots/business-homepage.png)

## Put it on your site

```bash
composer require capell-app/theme-business
```

Then, in the admin:

1. Open **System → Themes**. Business appears as an installed package definition.
2. Choose **Create theme** to turn that definition into a theme record you can edit.
3. Choose **Preview**, pick the site, page, and preset, and open it in a new tab. The live site is untouched at this point.
4. When it looks right, choose **Apply theme**. Set **Activation scope** to **Global** to change the default theme for every site that has no override of its own, or to **Selected sites** to change only the sites you name.

Applying a theme refreshes the frontend cache keys for the sites it affects, so the change is visible straight away.

### Start from the demo content

The demo seeds the Rapid Response Plumbing & Electrical site you see in the screenshots, rather than leaving you with empty pages:

```bash
php artisan capell:theme-business-demo
```

It accepts `--url`, `--languages`, and `--sites`, so you can seed a single site or a multilingual set.

## The pages you get

### The homepage pitch

The headline does the selling. It is set several steps larger than anything else on the page, wraps to two lines rather than shrinking, and is followed immediately by a trust line ("Plumbing and electrical businesses you can trust") and a short paragraph naming the response time. No hero image competes with the words.

### Service areas

The listing page is a coverage map in words: "Where we cover, and what it typically costs". It pairs the areas you serve with guide prices for common jobs — the two questions a caller asks before anything else.

![The Business service areas page: the headline "Service areas and guide prices — Rapid Response Plumbing & Electrical" runs across the full width in bold dark type, with the subheading "Where we cover, and what it typically costs" and a two-line explanatory paragraph beneath, on the same pale blue-grey background as the homepage.](screenshots/business-directory.png)

### A job, written up

Individual pages are cast as job stories rather than services. The demo entry — "Emergency burst pipe, fixed same day" — narrates the call at 8am, the technician on site at 8:40am, and the job dried out by noon. The times are the proof.

![The Business detail page: a two-line bold headline reading "Emergency burst pipe, fixed same day — Rapid Response Plumbing & Electrical", a bold subheading "A burst pipe under the kitchen sink, fixed before lunch", and a short two-line narrative paragraph, left-aligned with generous space beneath.](screenshots/business-detail.png)

### Contact

The busiest page in the theme, and the only one that departs from the plain type-led layout. It splits two ways: a large "Start the right conversation" headline over a routing table on the left, and a boxed white enquiry card on the right with name, work email, company, a topic dropdown, and a message field, closed by a solid teal **Send enquiry** button. Small teal category labels — Project scoping, Support, Migration planning, Partnerships — run down the left column, each with a one-line description of where that enquiry lands. A footer strip states the response time, location, and handover.

![The Business contact page: on the left a huge bold headline "Start the right conversation" above a divided table of teal category labels — Project scoping, Support, Migration planning, Partnerships — each with a bold title and two lines of description. On the right, a white rounded card headed "Send an enquiry" containing Name, Work email and Company text inputs, a Topic dropdown set to "Project scoping", a Message textarea, and a full-width teal Send enquiry button. A thin footer row reads Response: within 4 business hours, Location: London UK and remote-first, Handover: directly routed to the right team.](screenshots/business-contact.png)

## On a phone

The header collapses to the wordmark and a hamburger button. The headline keeps its weight and simply wraps to five lines rather than dropping a type step — the emergency-response claim still lands above the fold, with the intro paragraph directly under it.

![The Business homepage on a phone: a white header with the Capell wordmark and a hamburger menu button, then the same bold headline wrapped across five lines, the trust subheading, and the intro paragraph in one narrow column. The footer stacks the Blog link, wordmark, email, and Sitemap link centred.](screenshots/business-homepage-mobile.png)

## Before you install

Business extends the **Foundation** theme (`default`) rather than replacing it, and needs these packages present:

- `capell-app/core`
- `capell-app/theme-foundation`
- `capell-app/frontend`
- `capell-app/layout-builder`

Composer pulls them in for you. Business declares no conflicts.

It also supports `capell-app/blog` and `capell-app/form-builder` if you have them — the demo header links to a Blog section, and the contact page's enquiry form is where Form Builder earns its keep. Neither is required.

Colours, fonts, and spacing are Theme Studio tokens, so the slate-and-teal palette above is a starting point you can change under **Customize** without touching a Blade file.

---

For the package boundary, runtime surfaces, and troubleshooting, see the [package README](../README.md).

<!-- prettier-ignore-end -->
