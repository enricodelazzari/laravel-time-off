<?php

use Carbon\Carbon;
use EnricoDeLazzari\TimeOff\Support\WorkingDaysCalculator;

function makeCalculator(array $customOffs = []): WorkingDaysCalculator
{
    return new WorkingDaysCalculator(
        country: 'it',
        workingDays: [1, 2, 3, 4, 5],
        customOffs: collect($customOffs),
    );
}

it('counts working days in January 2026 for Italy', function () {
    // Jan 2026 IT: Thu 1 Jan (New Year) + Tue 6 Jan (Epiphany) → 20 working days
    $calculator = makeCalculator();

    expect($calculator->countBetween(
        Carbon::parse('2026-01-01'),
        Carbon::parse('2026-01-31'),
    ))->toBe(20);
});

it('considers weekends as non-working days', function () {
    $calculator = makeCalculator();

    expect($calculator->isWorkingDay(Carbon::parse('2026-05-16')))->toBeFalse() // Saturday
        ->and($calculator->isWorkingDay(Carbon::parse('2026-05-17')))->toBeFalse(); // Sunday
});

it('considers Italian public holidays as non-working days', function () {
    $calculator = makeCalculator();

    expect($calculator->isWorkingDay(Carbon::parse('2026-01-01')))->toBeFalse() // New Year
        ->and($calculator->isWorkingDay(Carbon::parse('2026-04-25')))->toBeFalse() // Liberation Day IT
        ->and($calculator->isWorkingDay(Carbon::parse('2026-12-25')))->toBeFalse(); // Christmas
});

it('considers a normal weekday as a working day', function () {
    $calculator = makeCalculator();

    expect($calculator->isWorkingDay(Carbon::parse('2026-05-15')))->toBeTrue(); // Friday
});

it('excludes custom days off', function () {
    $calculator = makeCalculator(['2026-05-15']);

    expect($calculator->isWorkingDay(Carbon::parse('2026-05-15')))->toBeFalse();
});

it('custom day off reduces working days count', function () {
    $without = makeCalculator();
    $with = makeCalculator(['2026-01-05']); // Monday, no holiday

    expect($without->countBetween(Carbon::parse('2026-01-01'), Carbon::parse('2026-01-31')) - 1)
        ->toBe($with->countBetween(Carbon::parse('2026-01-01'), Carbon::parse('2026-01-31')));
});

it('finds the next working day skipping weekend', function () {
    $calculator = makeCalculator();

    // Friday 2026-05-15 → next is Monday 2026-05-18
    expect($calculator->nextWorkingDay(Carbon::parse('2026-05-15'))->toDateString())
        ->toBe('2026-05-18');
});

it('finds the next working day skipping a holiday', function () {
    $calculator = makeCalculator();

    // 2026-04-24 (Friday) → next would be 04-25 (Liberation Day IT, Saturday also) → 04-27 Monday
    expect($calculator->nextWorkingDay(Carbon::parse('2026-04-24'))->toDateString())
        ->toBe('2026-04-27');
});

it('adds working days skipping weekends and holidays', function () {
    $calculator = makeCalculator();

    // From 2026-05-15 (Friday) + 1 working day = 2026-05-18 (Monday)
    expect($calculator->addWorkingDays(Carbon::parse('2026-05-15'), 1)->toDateString())
        ->toBe('2026-05-18');
});
