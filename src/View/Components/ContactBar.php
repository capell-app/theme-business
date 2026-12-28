<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Core\Support\Security\PublicUrlSanitizer;
use Capell\FoundationTheme\Support\LayoutChromeContent;
use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Models\Widget;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;
use Capell\ThemeBusiness\Support\PageSections;
use Capell\ThemeBusiness\Support\WidgetContent;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Override;

/**
 * Call and quote buttons that stay at the bottom of the screen on a phone.
 *
 * Asks for nothing new. The number is the one in the header, else the site's own, else the first one on the page. The
 * other button is the quote link of the header, else that of the page's quote section or hero, else the site's contact
 * page, and it is left out on the page it leads to. With neither there is no bar.
 */
final class ContactBar extends Component
{
    public readonly string $phoneNumber;

    public readonly string $quoteLabel;

    public readonly ?string $quoteUrl;

    public function __construct()
    {
        $navigation = LayoutChromeContent::navigation(Frontend::layout());
        $sections = iterator_to_array(PageSections::placed(), false);

        $this->phoneNumber = WidgetContent::text(data_get($navigation, 'phoneNumber'))
            ?: WidgetContent::text(Frontend::site()?->getMeta('phone'))
            ?: self::firstPhoneNumber($sections);

        [$label, $url] = self::quoteLink($navigation, $sections);

        $this->quoteLabel = $label;
        $this->quoteUrl = $url === null || self::isCurrentPage($url) ? null : $url;
    }

    #[Override]
    public function shouldRender(): bool
    {
        return $this->phoneNumber !== '' || $this->quoteUrl !== null;
    }

    #[Override]
    public function render(): View
    {
        return view('capell-theme-business::components.contact-bar');
    }

    /** @param  list<array{array{string, string, int}, Widget|null}>  $sections */
    private static function firstPhoneNumber(array $sections): string
    {
        foreach ($sections as [, $widget]) {
            $phoneNumber = WidgetComponentEnum::tryFrom((string) $widget?->getMetaComponent()) === null
                ? ''
                : WidgetContent::text($widget?->getMeta('phoneNumber'));

            if ($phoneNumber !== '') {
                return $phoneNumber;
            }
        }

        return '';
    }

    /**
     * @param  array<array-key, mixed>  $navigation
     * @param  list<array{array{string, string, int}, Widget|null}>  $sections
     * @return array{string, string|null}
     */
    private static function quoteLink(array $navigation, array $sections): array
    {
        $ownWords = (string) __('capell-theme-business::sections.quote_path.form_cta');
        $links = [[WidgetContent::text(data_get($navigation, 'ctaLabel')), data_get($navigation, 'ctaUrl')]];
        $heroLinks = [];

        foreach ($sections as [, $widget]) {
            $component = WidgetComponentEnum::tryFrom((string) $widget?->getMetaComponent());

            if ($component === WidgetComponentEnum::QuotePathStepper && $widget instanceof Widget) {
                $path = QuoteRequestPath::for($widget);

                // A link the section itself leaves out, such as a form page on a site without Form Builder, stays out of the bar.
                if ($path->hasQuoteButton()) {
                    $links[] = [$path->quoteButtonLabel(), $path->quoteUrl];
                }
            } elseif ($component === WidgetComponentEnum::Hero) {
                $heroLinks[] = [WidgetContent::text($widget?->getMeta('primaryLabel')), $widget?->getMeta('primaryUrl')];
            }
        }

        $contactPage = Frontend::getFrontendData('foundation.footer.contact_page');
        $contactLink = [WidgetContent::text(data_get($contactPage, 'translation.label')) ?: $ownWords, data_get($contactPage, 'pageUrl.full_url')];

        foreach ([...$links, ...$heroLinks, $contactLink] as [$label, $address]) {
            $url = PublicUrlSanitizer::sanitize($address);

            if ($label !== '' && $url !== null) {
                return [$label, $url];
            }
        }

        return ['', null];
    }

    private static function isCurrentPage(string $url): bool
    {
        $address = parse_url($url) ?: [];
        $isElsewhere = isset($address['host']) && strcasecmp($address['host'], request()->getHost()) !== 0;

        // A link to a section, such as `#quote`, still leads somewhere on the page it stands on.
        if ($isElsewhere || ($address['fragment'] ?? '') !== '') {
            return false;
        }

        return trim($address['path'] ?? '', '/') === trim(request()->path(), '/');
    }
}
