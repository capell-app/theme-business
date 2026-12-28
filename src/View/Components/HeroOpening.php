<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Contracts\Media\MediaContract;
use Capell\Core\Data\ImageSourceData;
use Capell\Core\Support\Security\PublicUrlSanitizer;
use Capell\FoundationTheme\Actions\ResolveHeroHeadingLevelAction;
use Capell\FoundationTheme\Actions\ResolvePublicImageAction;
use Capell\LayoutBuilder\Models\Widget;
use Capell\ThemeBusiness\Support\ReviewScore;
use Capell\ThemeBusiness\Support\WidgetContent;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Override;

/**
 * The Business homepage opening: the page's one h1, a quote button, a call
 * button, the average review score and a photograph.
 *
 * A class component, not an `@php` Blade block (see
 * `AssertsPublicThemeOutputSafety`'s `@php` policy). Everything is the
 * owner's widget content: a button needs a label and a safe destination, and
 * the photograph is the widget's own picture, else one at a safe URL. The score
 * needs a rating, and links to the reviews when their address is given. With no
 * heading the component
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

    public readonly string $backLabel;

    public readonly ?string $backUrl;

    public readonly string $phoneNumber;

    public readonly ReviewScore $score;

    public readonly ?string $reviewsUrl;

    public readonly MediaContract|ImageSourceData|string|null $picture;

    public readonly ?string $pictureAlt;

    public readonly string $headingLevel;

    public function __construct(Widget $widget)
    {
        $picture = $widget->relationLoaded('image') ? $widget->getRelation('image') : null;

        $this->heading = WidgetContent::text($widget->getMeta('heading'));
        $this->summary = WidgetContent::text($widget->getMeta('summary'));
        $this->primaryLabel = WidgetContent::text($widget->getMeta('primaryLabel'));
        $this->primaryUrl = PublicUrlSanitizer::sanitize($widget->getMeta('primaryUrl'));
        $this->backLabel = WidgetContent::text($widget->getMeta('backLabel'));
        $this->backUrl = PublicUrlSanitizer::sanitize($widget->getMeta('backUrl'));
        $this->phoneNumber = WidgetContent::text($widget->getMeta('phoneNumber'));
        $this->score = ReviewScore::from($widget->getMeta('ratingValue'), $widget->getMeta('reviewCount'));
        $this->reviewsUrl = PublicUrlSanitizer::sanitize($widget->getMeta('reviewsUrl'));
        $chosen = ResolvePublicImageAction::run($widget, $picture);
        $chosen = $chosen instanceof ImageSourceData && ! $chosen->isRenderable() ? null : $chosen;
        $this->picture = $chosen ?? PublicUrlSanitizer::sanitize($widget->getMeta('mediaUrl'));
        // A picture chosen in the editor brings its own description with it, never that of the one it replaces.
        $this->pictureAlt = $chosen === null ? WidgetContent::text($widget->getMeta('mediaAlt')) : null;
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

    /** On a page under another one: the way back to it. */
    public function hasBackLink(): bool
    {
        return $this->backLabel !== '' && $this->backUrl !== null;
    }

    #[Override]
    public function render(): View
    {
        return view('capell-theme-business::components.hero-opening');
    }
}
