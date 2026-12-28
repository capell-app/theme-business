<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Support;

use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\LayoutContainerVisibility;
use Capell\ThemeBusiness\Enums\WidgetComponentEnum;
use Capell\ThemeBusiness\View\Components\QuoteRequestPath;

/**
 * Whether the page shows a telephone number elsewhere, so the strip of hours and promises never shows it twice.
 *
 * Reads only the layout and the widgets that were loaded to draw this page.
 */
final class PagePhoneNumbers
{
    /** True when the hero has a number, or when the header, a quote section or an earlier strip shows this one. */
    public static function showElsewhere(string $phoneNumber, string $containerKey, string $widgetKey, int $occurrence): bool
    {
        $isLaterStrip = false;

        if (self::same($phoneNumber, data_get(LayoutContainerVisibility::visible(Frontend::layout()?->containers), 'header.meta.navigation.phoneNumber'))) {
            return true;
        }

        foreach (PageSections::placed() as [$place, $widget]) {
            if ($place === [$containerKey, $widgetKey, $occurrence]) {
                $isLaterStrip = true;
            } elseif ($widget instanceof Widget && self::shows($widget, $phoneNumber, $isLaterStrip)) {
                return true;
            }
        }

        return false;
    }

    private static function shows(Widget $widget, string $phoneNumber, bool $isLaterStrip): bool
    {
        $own = WidgetContent::text($widget->getMeta('phoneNumber'));

        return $own !== '' && match (WidgetComponentEnum::tryFrom((string) $widget->getMetaComponent())) {
            // Without a heading the hero is not drawn at all.
            WidgetComponentEnum::Hero => WidgetContent::text($widget->getMeta('heading')) !== '',
            WidgetComponentEnum::QuotePathStepper => self::same($phoneNumber, $own) && QuoteRequestPath::for($widget)->showsDirectContact(),
            WidgetComponentEnum::EmergencyAvailabilityBanner => self::same($phoneNumber, $own) && ! $isLaterStrip,
            default => false,
        };
    }

    /** `0808 157 0192` and `0808-1570192` are one number. */
    private static function same(string $one, mixed $other): bool
    {
        $digits = static fn (string $number): string => preg_replace('/\D+/', '', $number) ?: $number;

        return $digits($one) === $digits(WidgetContent::text($other));
    }
}
