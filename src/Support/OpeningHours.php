<?php

declare(strict_types=1);

namespace Capell\ThemeBusiness\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use DateTimeZone;

/**
 * The opening hours an owner filled in, and what is true of them at one moment.
 *
 * Each span is a start and a length in minutes, counted from Monday 0:00 in the site's time zone. Spans may run past
 * midnight, and past the end of the week. A span that starts on a closed date is left out whole. Foundation's
 * `opening-hours.js` does the same sums in the browser, because a stored copy of a page may be read long after it was
 * written: keep the two alike.
 *
 * What is true of one moment needs a time zone. Without one, only {@see weekText()} is safe to show.
 */
final readonly class OpeningHours
{
    /** @var list<string> */
    public const array DAYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

    private const int DAY = 1440;

    private const int WEEK = 10080;

    /**
     * @param  list<array{int, int}>  $spans  start and length
     * @param  list<string>  $closedDates  as `2026-12-25`
     */
    private function __construct(public array $spans, public ?string $timezone, public array $closedDates) {}

    /** The zone somebody chose for the site, on the site's own screen, or null when nobody did. */
    public static function chosenZone(mixed $site): ?string
    {
        $zone = data_get($site, 'admin.timezone');

        return is_string($zone) && in_array($zone, DateTimeZone::listIdentifiers(), true) ? $zone : null;
    }

    /**
     * @param  mixed  $rows  `days` (short English names), `opens` and `closes` (`7:30`); a row that lacks one is left out
     * @param  string|null  $timezone  as {@see chosenZone()} gives it
     * @param  mixed  $closedDates  rows with a `date` as `2026-12-25`; anything else is left out
     */
    public static function from(mixed $rows, ?string $timezone, mixed $closedDates = []): self
    {
        $spans = [];

        foreach (is_array($rows) ? $rows : [] as $row) {
            $opens = self::minutes(data_get($row, 'opens'));
            $closes = self::minutes(data_get($row, 'closes'));
            $days = data_get($row, 'days');

            if ($opens === null) {
                continue;
            }

            if ($closes === null) {
                continue;
            }

            foreach (is_array($days) ? $days : [] as $day) {
                $index = array_search($day, self::DAYS, true);

                if ($index !== false) {
                    // Closing at or before the opening time means the next day; the same time twice is the whole day.
                    $spans[] = [$index * self::DAY + $opens, $closes > $opens ? $closes - $opens : $closes - $opens + self::DAY];
                }
            }
        }

        sort($spans);

        return new self($spans, $timezone, self::dates($closedDates));
    }

    public function isEmpty(): bool
    {
        return $this->spans === [];
    }

    public function isOpenAt(DateTimeInterface $moment): bool
    {
        return $this->spanAt($this->local($moment)) !== null;
    }

    /** Shut all day on a date the owner named, apart from the hours that began the evening before. */
    public function isClosedTodayAt(DateTimeInterface $moment): bool
    {
        $local = $this->local($moment);

        return $this->isClosedDate($local) && $this->spanAt($local) === null;
    }

    /** Today's hours while open, and the next opening while closed, in the reader's language. */
    public function textAt(DateTimeInterface $moment): string
    {
        $local = $this->local($moment);
        $now = self::minuteOfWeek($local);
        $span = $this->spanAt($local);
        $words = self::words();

        if ($span !== null) {
            [$start, $length] = $span;

            return match (true) {
                $length >= self::DAY => $words['allDay'],
                intdiv($start, self::DAY) === intdiv($now, self::DAY) => self::fill($words['today'], $start, $start + $length),
                default => self::fill($words['until'], $start, $start + $length),
            };
        }

        $opens = $this->nextOpening($local);

        if ($opens === null) {
            return '';
        }

        return match (intdiv($opens, self::DAY) - intdiv($now, self::DAY)) {
            0 => self::fill($words['opensToday'], $opens),
            1 => self::fill($words['opensTomorrow'], $opens),
            default => str_replace(':day', $words['days'][intdiv($opens, self::DAY) % 7], self::fill($words['opensDay'], $opens)),
        };
    }

    /** The whole week in one line, such as `Mon–Fri 7:30–18:00; Sat 8:00–13:00`. True at any moment, in any zone. */
    public function weekText(): string
    {
        return implode('; ', array_map(
            static fn (array $row): string => $row['days'] . ' ' . $row['hours'],
            array_filter($this->week('ddd'), static fn (array $row): bool => $row['hours'] !== ''),
        ));
    }

    /**
     * The week as rows, with neighbouring days that have the same hours in one row. A day off has no hours.
     *
     * @return list<array{days: string, hours: string}>
     */
    public function week(string $dayFormat = 'dddd'): array
    {
        if ($this->isEmpty()) {
            return [];
        }

        $times = array_fill(0, 7, []);

        foreach ($this->spans as [$start, $length]) {
            $times[intdiv($start, self::DAY)][] = $length === self::DAY && $start % self::DAY === 0
                ? '0:00–24:00'
                : self::clock($start) . '–' . self::clock($start + $length);
        }

        $groups = [];

        foreach ($times as $day => $hours) {
            $hours = implode(', ', array_unique($hours));
            $last = array_key_last($groups);

            if ($last !== null && $groups[$last]['hours'] === $hours) {
                $groups[$last]['to'] = $day;
            } else {
                $groups[] = ['from' => $day, 'to' => $day, 'hours' => $hours];
            }
        }

        $days = self::dayNames($dayFormat);

        return array_map(
            static fn (array $group): array => [
                'days' => $days[$group['from']] . ($group['to'] > $group['from'] ? '–' . $days[$group['to']] : ''),
                'hours' => $group['hours'],
            ],
            $groups,
        );
    }

    /**
     * What the browser needs to say the same thing later.
     *
     * @return array{zone: string|null, spans: list<array{int, int}>, closedDates: list<string>, words: array<string, mixed>}
     */
    public function forBrowser(): array
    {
        return ['zone' => $this->timezone, 'spans' => $this->spans, 'closedDates' => $this->closedDates, 'words' => self::words()];
    }

    /** @return array{open: string, closed: string, closedToday: string, today: string, until: string, allDay: string, opensToday: string, opensTomorrow: string, opensDay: string, days: list<string>} */
    private static function words(): array
    {
        $line = static fn (string $key): string => (string) __('capell-theme-business::sections.availability.' . $key);

        return [
            'open' => $line('open_label'),
            'closed' => $line('closed_label'),
            'closedToday' => $line('closed_today_label'),
            'today' => $line('today'),
            'until' => $line('until'),
            'allDay' => $line('all_day'),
            'opensToday' => $line('opens_today'),
            'opensTomorrow' => $line('opens_tomorrow'),
            'opensDay' => $line('opens_day'),
            'days' => self::dayNames('dddd'),
        ];
    }

    /** @return list<string> from Monday, in the reader's language */
    private static function dayNames(string $format): array
    {
        $monday = CarbonImmutable::parse('monday')->settings(['locale' => app()->getLocale()]);

        return array_map(static fn (int $day): string => $monday->addDays($day)->isoFormat($format), range(0, 6));
    }

    private static function fill(string $line, int $from, ?int $to = null): string
    {
        return strtr($line, [':from' => self::clock($from), ':time' => self::clock($from), ':to' => self::clock($to ?? $from)]);
    }

    private static function clock(int $minutes): string
    {
        return sprintf('%d:%02d', intdiv($minutes % self::DAY, 60), $minutes % 60);
    }

    private static function minutes(mixed $time): ?int
    {
        if (! is_string($time) || preg_match('/^([01]?\d|2[0-4]):([0-5]\d)(?::\d\d)?$/', trim($time), $parts) !== 1) {
            return null;
        }

        $minutes = (int) $parts[1] * 60 + (int) $parts[2];

        return $minutes <= self::DAY ? $minutes % self::DAY : null;
    }

    /** @return list<string> */
    private static function dates(mixed $dates): array
    {
        $dates = array_filter(
            array_map(static fn (mixed $row): mixed => data_get($row, 'date'), is_array($dates) ? $dates : []),
            static fn (mixed $date): bool => is_string($date)
                && preg_match('/^(\d{4})-(\d\d)-(\d\d)$/', $date, $parts) === 1
                && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]),
        );
        sort($dates);

        return array_values(array_unique($dates));
    }

    private static function minuteOfWeek(CarbonImmutable $local): int
    {
        return ($local->dayOfWeekIso - 1) * self::DAY + $local->hour * 60 + $local->minute;
    }

    /** @return array{int, int}|null */
    private function spanAt(CarbonImmutable $local): ?array
    {
        $minute = self::minuteOfWeek($local);

        foreach ($this->spans as $span) {
            $since = ($minute - $span[0] + self::WEEK) % self::WEEK;
            // Open for longer than today has lasted means it opened yesterday.
            $openedOn = $since > $minute % self::DAY ? $local->subDay() : $local;

            if ($since < $span[1] && ! $this->isClosedDate($openedOn)) {
                return $span;
            }
        }

        return null;
    }

    /** Minutes from Monday 0:00 of this week, or null when it is so far off that a weekday would not name it. */
    private function nextOpening(CarbonImmutable $local): ?int
    {
        $now = self::minuteOfWeek($local);
        $openings = [];

        foreach ($this->spans as [$start]) {
            $opens = $now + ($start - $now + self::WEEK) % self::WEEK;

            if (! $this->isClosedDate($local->addDays(intdiv($opens, self::DAY) - intdiv($now, self::DAY)))) {
                $openings[] = $opens;
            }
        }

        return $openings === [] ? null : min($openings);
    }

    private function isClosedDate(CarbonImmutable $local): bool
    {
        return in_array($local->format('Y-m-d'), $this->closedDates, true);
    }

    private function local(DateTimeInterface $moment): CarbonImmutable
    {
        return CarbonImmutable::instance($moment)->setTimezone($this->timezone ?? 'UTC');
    }
}
