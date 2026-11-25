<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Enums;

use Capell\ThemeBusiness\BusinessThemeServiceProvider;

/**
 * Business's own bespoke layout-builder widget component keys.
 *
 * Registered against the shared, cross-package
 * `Capell\Core\Support\Renderables\RenderableRegistry` (type
 * `layout-widget`) by {@see BusinessThemeServiceProvider}, mirroring the
 * pattern established by `Capell\ThemePlatform\Enums\WidgetComponentEnum`
 * for the reference layout-native theme conversion.
 *
 * These nine are Business's Part 2 §E signature widgets for the
 * service-business vertical (quote-led trades and local services): the
 * hero (the page's one h1, a quote button, a call button and a photograph),
 * locality coverage, before/after proof, the state-driven emergency
 * availability banner (this theme's headline "urgency" mechanic), a
 * numbered quote path, accreditation strips, a review wall, a pricing
 * guide table, and team-on-the-road cards. `navigation` / `footer` are
 * wired separately through the shared Foundation header/footer chrome
 * (Business registers no bespoke header/footer interceptor), not through
 * this enum.
 */
enum WidgetComponentEnum: string
{
    case Hero = 'capell.widget.business.hero';
    case ServiceAreaMapGrid = 'capell.widget.business.service-area-map-grid';
    case BeforeAfterComparison = 'capell.widget.business.before-after-comparison';
    case EmergencyAvailabilityBanner = 'capell.widget.business.emergency-availability-banner';
    case QuotePathStepper = 'capell.widget.business.quote-path-stepper';
    case AccreditationInsuranceStrips = 'capell.widget.business.accreditation-insurance-strips';
    case ReviewProofWall = 'capell.widget.business.review-proof-wall';
    case PricingGuideTable = 'capell.widget.business.pricing-guide-table';
    case TeamOnTheRoadCards = 'capell.widget.business.team-on-the-road-cards';
}
