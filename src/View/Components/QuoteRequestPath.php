<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Support\Security\PublicUrlSanitizer;
use Capell\LayoutBuilder\Models\Widget;
use Capell\ThemeBusiness\Support\BookingsAvailability;
use Capell\ThemeBusiness\Support\FormBuilderAvailability;
use Capell\ThemeBusiness\Support\WidgetContent;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Override;

/**
 * Provider-resolved optional-integration fallback for Business's quote path:
 * a real PHP class component (not a public `@php` Blade block — see
 * `AssertsPublicThemeOutputSafety`'s `@php` policy) that decides, at render
 * time, which of three quote-request paths the theme's Blade markup should
 * present:
 *
 * - `form-builder` installed: a link to the page with the form. The `form` style of the quote section draws the form
 *   itself (see WidgetContent::form()).
 * - `bookings` installed (and no form-builder): a booking-slot picker CTA.
 * - neither installed: a plain `mailto:`/`tel:` fallback card.
 *
 * A closing band (`$showsEveryWay`) offers all the ways the owner filled in
 * beside each other: the quote page, the telephone number and the email.
 *
 * The owner's link is also shown when it is the only way they gave.
 *
 * The Blade view only ever branches on the plain `$path` string this
 * component resolves; it never calls `CapellCore::isPackageInstalled()` or
 * any package-detection API itself.
 */
final class QuoteRequestPath extends Component
{
    public string $path;

    public readonly string $quoteUrl;

    public function __construct(
        public readonly string $phoneNumber,
        public readonly string $emailAddress,
        string $quoteUrl = '',
        public readonly string $quoteLabel = '',
        public readonly bool $showsEveryWay = false,
    ) {
        $this->quoteUrl = PublicUrlSanitizer::sanitize($quoteUrl) ?? '';
        $this->path = match (true) {
            // Without the address of the form or the bookings page, its button would go nowhere.
            $this->quoteUrl === '' => 'mailto',
            FormBuilderAvailability::check() => 'form',
            BookingsAvailability::check() => 'bookings',
            default => 'mailto',
        };
    }

    /** The ways to get in touch that a quote section holds. */
    public static function for(Widget $widget): self
    {
        return new self(
            phoneNumber: WidgetContent::text($widget->getMeta('phoneNumber')),
            emailAddress: WidgetContent::text($widget->getMeta('emailAddress')),
            quoteUrl: WidgetContent::text($widget->getMeta('quoteUrl')),
            quoteLabel: WidgetContent::text($widget->getMeta('quoteLabel')),
            showsEveryWay: in_array($widget->getMeta('variant'), ['band', 'form'], true),
        );
    }

    /** The card is left out when the owner gave no way to get in touch. */
    #[Override]
    public function shouldRender(): bool
    {
        return $this->hasQuoteButton() || $this->phoneNumber !== '' || $this->emailAddress !== '';
    }

    public function hasQuoteButton(): bool
    {
        $isOnlyWay = $this->phoneNumber === '' && $this->emailAddress === '';

        return $this->path !== 'mailto' || ($this->quoteUrl !== '' && ($this->showsEveryWay || $isOnlyWay));
    }

    public function showsDirectContact(): bool
    {
        return $this->path === 'mailto' || $this->showsEveryWay;
    }

    public function quoteButtonLabel(): string
    {
        return $this->quoteLabel !== '' ? $this->quoteLabel : (string) __(
            'capell-theme-business::sections.quote_path.' . ($this->path === 'bookings' ? 'bookings_cta' : 'form_cta'),
        );
    }

    #[Override]
    public function render(): View
    {
        return view('capell-theme-business::components.quote-request-path');
    }
}
