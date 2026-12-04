<?php

declare(strict_types=1);

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Nova\Foundation\Helpers\DateHelper;

test('date formatters use the requested timezone across a year boundary', function (string $dateClass, string $method, string $expected): void {
    app()->setLocale('en');
    $date = $dateClass::parse('2024-01-01 01:30:00', 'UTC')->locale('en');

    $formatted = DateHelper::$method($date, 'America/Los_Angeles');

    expect($formatted)->toBe($expected);
})->with([
    'mutable' => [Carbon::class],
    'immutable' => [CarbonImmutable::class],
])->with([
    'date' => ['formatDate', 'Dec 31, 2023'],
    'day and month' => ['formatDayAndMonthInParenthesis', 'Sunday (Dec 31st)'],
    'day number' => ['formatDayNumber', '31'],
    'full date' => ['formatFullDate', 'Sunday, Dec 31st 2023'],
    'long month and year' => ['formatLongMonthAndYear', 'December 2023'],
    'month and day' => ['formatMonthAndDay', 'December 31st'],
    'month and year' => ['formatMonthAndYear', 'Dec 2023'],
    'month number' => ['formatMonthNumber', 'Dec'],
    'short date with time' => ['formatShortDateWithTime', 'Dec 31, 2023 05:30 PM'],
    'short day' => ['formatShortDay', 'Sun'],
    'short month and day' => ['formatShortMonthAndDay', 'Dec 31'],
]);

test('date formatting defaults to UTC when no user timezone is available', function (): void {
    app()->setLocale('en');
    $date = CarbonImmutable::parse('2023-12-31 17:30:00', 'America/Los_Angeles')->locale('en');

    $formatted = DateHelper::formatDate($date);

    expect($formatted)->toBe('Jan 01, 2024');
});
