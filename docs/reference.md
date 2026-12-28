# Trades and Local Services reference

<!-- prettier-ignore-start -->

Developer reference for `capell-app/theme-business`. Start with the [README](../README.md) for what the extension does and how to install it.

## Package Details

Trades and Local Services is an **Available** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-business` and extends these surfaces: frontend.

- Status: Available
- Tier: free
- Bundle: themes
- Composer package: `capell-app/theme-business`
- Namespace: `Capell\ThemeBusiness`
- Theme key: `business`

## Technical Shape

### Service providers

- `Capell\ThemeBusiness\BusinessThemeServiceProvider`
- `Capell\ThemeBusiness\Providers\ConsoleServiceProvider`

### Filament classes

- `BusinessWidgetContentExtender`
- `StoredContent`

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

- `packages/theme-business/resources/views/components/availability-strip.blade.php`
- `packages/theme-business/resources/views/components/blog-tips-rail.blade.php`
- `packages/theme-business/resources/views/components/business-footer.blade.php`
- `packages/theme-business/resources/views/components/business-header.blade.php`
- `packages/theme-business/resources/views/components/contact-bar.blade.php`
- `packages/theme-business/resources/views/components/hero-opening.blade.php`
- `packages/theme-business/resources/views/components/icon.blade.php`
- `packages/theme-business/resources/views/components/quote-request-path.blade.php`
- `packages/theme-business/resources/views/components/review-stars.blade.php`
- `packages/theme-business/resources/views/components/review.blade.php`
- `packages/theme-business/resources/views/components/week-hours.blade.php`
- `packages/theme-business/resources/views/widget/accreditation-insurance-strips.blade.php`
- `packages/theme-business/resources/views/widget/before-after-comparison.blade.php`
- `packages/theme-business/resources/views/widget/common-questions.blade.php`
- `packages/theme-business/resources/views/widget/emergency-availability-banner.blade.php`
- `packages/theme-business/resources/views/widget/hero-opening.blade.php`
- `packages/theme-business/resources/views/widget/pricing-guide-table.blade.php`
- `packages/theme-business/resources/views/widget/quote-path-stepper.blade.php`
- `packages/theme-business/resources/views/widget/review-proof-wall.blade.php`
- `packages/theme-business/resources/views/widget/service-area-map-grid.blade.php`
- `packages/theme-business/resources/views/widget/team-on-the-road-cards.blade.php`

### Cache tags

- `theme-business`


## Data Model

This theme has no schema impact. It relies on core Capell site, page, locale, and theme records instead of declaring package-owned tables.

<!-- prettier-ignore-end -->
