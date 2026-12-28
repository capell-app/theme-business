<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\View\Components;

use Capell\Frontend\Facades\Frontend;
use Capell\LayoutBuilder\Models\Widget;
use Capell\ThemeBusiness\Support\OpeningHours;
use Capell\ThemeBusiness\Support\PagePhoneNumbers;
use Capell\ThemeBusiness\Support\WidgetContent;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Date;
use Illuminate\View\Component;
use Override;

/**
 * What a worried visitor checks first: whether the business is open now, and what it promises.
 *
 * Every entry is the owner's: the opening hours decide "open now", in the site's time zone, and each promise is their
 * own words. An entry without words is left out, and with none filled in the section prints nothing. Without hours a
 * notice the owner chose (`after-hours` or `closed`) is still shown, but "open now" is never said without hours. A
 * site without a time zone of its own shows the hours of the week, and nothing about now. A telephone number is shown
 * only where the page has it nowhere else.
 */
final class AvailabilityStrip extends Component
{
    public readonly bool $isCompact;

    /** `open`, `closed`, `after-hours`, `hours` (the week, and nothing about now), or null when there is nothing true to say. */
    public readonly ?string $state;

    public readonly string $label;

    public readonly string $detail;

    /** @var array<string, mixed>|null what the browser needs to keep "open now" true */
    public readonly ?array $hours;

    /** @var list<array{icon: string, title: string, detail: string}> */
    public readonly array $facts;

    public readonly string $phoneNumber;

    public function __construct(Widget $widget, string $containerKey = '', int $occurrence = 1)
    {
        $phoneNumber = WidgetContent::text($widget->getMeta('phoneNumber'));
        $this->phoneNumber = $phoneNumber !== '' && PagePhoneNumbers::showElsewhere($phoneNumber, $containerKey, (string) $widget->key, $occurrence) ? '' : $phoneNumber;
        $this->isCompact = $widget->getMeta('variant') === 'compact';
        $this->facts = $this->isCompact ? [] : self::facts($widget);

        $hours = OpeningHours::from($widget->getMeta('hours'), OpeningHours::chosenZone(Frontend::site()), $widget->getMeta('closedDates'));
        $outOfHours = WidgetContent::text($widget->getMeta('outOfHoursText'));

        if (! $hours->isEmpty() && $hours->timezone === null) {
            $this->state = 'hours';
            $this->label = (string) __('capell-theme-business::sections.availability.hours_label');
            $this->detail = $hours->weekText();
            $this->hours = null;

            return;
        }

        if (! $hours->isEmpty()) {
            $now = Date::now();
            $isOpen = $hours->isOpenAt($now);
            $browser = $hours->forBrowser();

            $this->state = $isOpen ? 'open' : 'closed';
            $this->label = (string) __('capell-theme-business::sections.availability.' . match (true) {
                $isOpen => 'open_label',
                $hours->isClosedTodayAt($now) => 'closed_today_label',
                default => 'closed_label',
            });
            $this->detail = ! $isOpen && $outOfHours !== '' ? $outOfHours : $hours->textAt($now);
            $this->hours = ['words' => [...$browser['words'], 'closedText' => $outOfHours]] + $browser;

            return;
        }

        $notice = $widget->getMeta('state');

        $this->state = in_array($notice, ['after-hours', 'closed'], true) ? $notice : null;
        $this->label = match ($this->state) {
            'after-hours' => (string) __('capell-theme-business::sections.availability.state_after_hours_label'),
            'closed' => (string) __('capell-theme-business::sections.availability.closed_label'),
            default => '',
        };
        $this->detail = $this->state === null ? '' : $outOfHours;
        $this->hours = null;
    }

    #[Override]
    public function shouldRender(): bool
    {
        return $this->state !== null || $this->facts !== [] || $this->phoneNumber !== '';
    }

    #[Override]
    public function render(): View
    {
        return view('capell-theme-business::components.availability-strip');
    }

    /** @return list<array{icon: string, title: string, detail: string}> */
    private static function facts(Widget $widget): array
    {
        $facts = [];

        foreach (['response' => 'responseTime', 'price' => 'priceFact', 'guarantee' => 'guaranteeFact', 'insurance' => 'insuranceFact'] as $icon => $field) {
            $title = WidgetContent::text($widget->getMeta($field));

            if ($title !== '') {
                $facts[] = ['icon' => $icon, 'title' => $title, 'detail' => WidgetContent::text($widget->getMeta($field . 'Detail'))];
            }
        }

        return $facts;
    }
}
