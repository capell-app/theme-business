<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Support\Security\PublicUrlSanitizer;
use Capell\FoundationTheme\Actions\ResolveHeroHeadingLevelAction;
use Capell\LayoutBuilder\Models\Widget;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Override;

/**
 * The Business homepage opening: the page's one h1, a quote button, a call
 * button and a photograph.
 *
 * A class component, not an `@php` Blade block (see
 * `AssertsPublicThemeOutputSafety`'s `@php` policy). Everything is the
 * owner's widget content: a button needs a label and a safe destination, and
 * the photograph renders only from a safe URL. With no heading the component
 * prints nothing and does not take the page's h1, so the page title keeps it.
 *
 * The heading level comes from the shared hero heading resolver, so the
 * page-content widget after the hero drops to an h2 and does not print the
 * page title a second time. The component is named so the shared hero view
 * composer does not run on it: the composer would claim the h1 even for a
 * hero with no heading.
 */
final class HeroOpening extends Component
{
    public readonly string $heading;

    public readonly string $summary;

    public readonly string $primaryLabel;

    public readonly ?string $primaryUrl;

    public readonly string $phoneNumber;

    public readonly ?string $mediaUrl;

    public readonly string $mediaAlt;

    public readonly string $headingLevel;

    public function __construct(Widget $widget)
    {
        $this->heading = self::text($widget->getMeta('heading'));
        $this->summary = self::text($widget->getMeta('summary'));
        $this->primaryLabel = self::text($widget->getMeta('primaryLabel'));
        $this->primaryUrl = PublicUrlSanitizer::sanitize($widget->getMeta('primaryUrl'));
        $this->phoneNumber = self::text($widget->getMeta('phoneNumber'));
        $this->mediaUrl = PublicUrlSanitizer::sanitize($widget->getMeta('mediaUrl'));
        $this->mediaAlt = self::text($widget->getMeta('mediaAlt'));
        $this->headingLevel = $this->heading === ''
            ? ResolveHeroHeadingLevelAction::SECONDARY
            : ResolveHeroHeadingLevelAction::run(hasHeading: true);
    }

    #[Override]
    public function shouldRender(): bool
    {
        return $this->heading !== '';
    }

    public function hasPrimaryAction(): bool
    {
        return $this->primaryLabel !== '' && $this->primaryUrl !== null;
    }

    #[Override]
    public function render(): View
    {
        return view('capell-theme-business::components.hero-opening');
    }

    private static function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
