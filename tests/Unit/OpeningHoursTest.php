<?php

declare(strict_types=1);

use Capell\ThemeBusiness\Support\OpeningHours;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Lang;

/*
 * The browser answers the same cases in tests/JavaScript/opening-hours.test.mjs, so a stored page and a new one never
 * disagree about "open now".
 */

/** @return array{rows: list<array<string, mixed>>, timezone: string, spans: list<array{int, int}>, moments: list<array{case: string, at: string, open: bool, text: string}>, closedDates: list<string>, closedMoments: list<array{case: string, at: string, open: bool, today: bool, text: string}>, farAway: array{rows: list<array<string, mixed>>, spans: list<array{int, int}>, at: string, text: string}} */
function openingHoursCases(): array
{
    /** @var array{rows: list<array<string, mixed>>, timezone: string, spans: list<array{int, int}>, moments: list<array{case: string, at: string, open: bool, text: string}>, closedDates: list<string>, closedMoments: list<array{case: string, at: string, open: bool, today: bool, text: string}>, farAway: array{rows: list<array<string, mixed>>, spans: list<array{int, int}>, at: string, text: string}} $cases */
    $cases = json_decode((string) file_get_contents(dirname(__DIR__, 4) . '/tests/JavaScript/fixtures/opening-hours.json'), true, flags: JSON_THROW_ON_ERROR);

    return $cases;
}

beforeEach(function (): void {
    Lang::addNamespace('capell-theme-business', dirname(__DIR__, 2) . '/resources/lang');
});

it('is open exactly when the owner said so, in the time zone of the site', function (): void {
    $cases = openingHoursCases();
    $hours = OpeningHours::from($cases['rows'], $cases['timezone']);

    expect($hours->spans)->toBe($cases['spans']);

    foreach ($cases['moments'] as $moment) {
        $at = CarbonImmutable::parse($moment['at']);

        expect($hours->isOpenAt($at))->toBe($moment['open'], $moment['case'])
            ->and($hours->textAt($at))->toBe($moment['text'], $moment['case']);
    }

    $far = $cases['farAway'];

    expect(OpeningHours::from($far['rows'], $cases['timezone'])->textAt(CarbonImmutable::parse($far['at'])))->toBe($far['text']);
});

it('keeps to the closed dates, and to the hours that began before one', function (): void {
    $cases = openingHoursCases();
    $hours = OpeningHours::from($cases['rows'], $cases['timezone'], array_map(static fn (?string $date): array => ['date' => $date], [...$cases['closedDates'], '2026-02-31', 'Christmas', null]));

    expect($hours->closedDates)->toBe($cases['closedDates']);

    foreach ($cases['closedMoments'] as $moment) {
        $at = CarbonImmutable::parse($moment['at']);

        expect($hours->isOpenAt($at))->toBe($moment['open'], $moment['case'])
            ->and($hours->isClosedTodayAt($at))->toBe($moment['today'], $moment['case'])
            ->and($hours->textAt($at))->toBe($moment['text'], $moment['case']);
    }
});

it('names no next opening when the coming week has none', function (): void {
    $hours = OpeningHours::from([['days' => ['mon'], 'opens' => '9:00', 'closes' => '17:00']], 'UTC', [['date' => '2026-12-28']]);

    expect($hours->textAt(CarbonImmutable::parse('2026-12-26T09:00:00Z')))->toBe('');
});

it('leaves out rows that are not hours', function (): void {
    $hours = OpeningHours::from([
        ['days' => ['mon'], 'opens' => '9:00'],
        ['days' => ['someday'], 'opens' => '9:00', 'closes' => '17:00'],
        ['days' => ['tue'], 'opens' => '25:00', 'closes' => '17:00'],
        'not a row',
    ], null);

    expect($hours->isEmpty())->toBeTrue()
        ->and($hours->isOpenAt(CarbonImmutable::now()))->toBeFalse()
        ->and($hours->textAt(CarbonImmutable::now()))->toBe('')
        ->and($hours->weekText())->toBe('')
        ->and(OpeningHours::from('nonsense', null)->isEmpty())->toBeTrue();
});

it('knows only the zone that somebody chose for the site', function (): void {
    config()->set('app.timezone', 'Europe/Berlin');

    expect(OpeningHours::chosenZone(['admin' => ['timezone' => 'Europe/London']]))->toBe('Europe/London')
        ->and(OpeningHours::chosenZone(['admin' => ['timezone' => 'Nowhere/Land']]))->toBeNull()
        ->and(OpeningHours::chosenZone(['admin' => null]))->toBeNull()
        ->and(OpeningHours::chosenZone(null))->toBeNull();
});

it('says the hours of the week in one line', function (): void {
    expect(OpeningHours::from(openingHoursCases()['rows'], null)->weekText())->toBe('Mon–Thu 7:30–18:00; Fri 22:00–2:00; Sun 23:00–1:30')
        ->and(OpeningHours::from([
            ['days' => ['mon', 'tue'], 'opens' => '8:00', 'closes' => '12:00'],
            ['days' => ['mon', 'tue'], 'opens' => '13:00', 'closes' => '17:00'],
            ['days' => ['wed'], 'opens' => '0:00', 'closes' => '0:00'],
        ], null)->weekText())->toBe('Mon–Tue 8:00–12:00, 13:00–17:00; Wed 0:00–24:00');
});

it('says day and night when a day has no closing time of its own', function (): void {
    $hours = OpeningHours::from([['days' => OpeningHours::DAYS, 'opens' => '00:00', 'closes' => '00:00']], 'UTC');

    expect($hours->isOpenAt(CarbonImmutable::parse('2026-01-07T03:00:00Z')))->toBeTrue()
        ->and($hours->textAt(CarbonImmutable::parse('2026-01-07T03:00:00Z')))->toBe('Day and night');
});

it('lists the whole week with neighbouring days together, and says which days are off', function (): void {
    $hours = OpeningHours::from([
        ['days' => ['mon', 'tue', 'wed'], 'opens' => '9:00', 'closes' => '12:00'],
        ['days' => ['mon', 'tue', 'wed'], 'opens' => '13:00', 'closes' => '17:00'],
        ['days' => ['fri'], 'opens' => '9:00', 'closes' => '12:00'],
    ], null);

    expect($hours->week())->toBe([
        ['days' => 'Monday–Wednesday', 'hours' => '9:00–12:00, 13:00–17:00'],
        ['days' => 'Thursday', 'hours' => ''],
        ['days' => 'Friday', 'hours' => '9:00–12:00'],
        ['days' => 'Saturday–Sunday', 'hours' => ''],
    ])->and($hours->weekText())->toBe('Mon–Wed 9:00–12:00, 13:00–17:00; Fri 9:00–12:00')
        ->and(OpeningHours::from([], null)->week())->toBe([]);
});
