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
 * These ten are Business's signature widgets for quote-led trades and local
 * services: the hero (the page's one h1, a quote button, a call button, the
 * review score and a photograph), locality coverage, before/after proof, the
 * strip with today's opening hours and the owner's promises, a numbered quote
 * path that is also the closing band, accreditation strips, a review wall, a
 * pricing guide, team-on-the-road cards, and the questions people ask.
 * `navigation` / `footer` are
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
    case CommonQuestions = 'capell.widget.business.common-questions';

    /** The icon in the Add widget window. */
    public function icon(): string
    {
        return match ($this) {
            self::Hero => 'heroicon-o-phone',
            self::ServiceAreaMapGrid => 'heroicon-o-map-pin',
            self::BeforeAfterComparison => 'heroicon-o-arrows-right-left',
            self::EmergencyAvailabilityBanner => 'heroicon-o-clock',
            self::QuotePathStepper => 'heroicon-o-numbered-list',
            self::AccreditationInsuranceStrips => 'heroicon-o-shield-check',
            self::ReviewProofWall => 'heroicon-o-chat-bubble-left-right',
            self::PricingGuideTable => 'heroicon-o-banknotes',
            self::TeamOnTheRoadCards => 'heroicon-o-user-group',
            self::CommonQuestions => 'heroicon-o-question-mark-circle',
        };
    }
}
