<?php

use EnricoDeLazzari\TimeOff\Concerns\HasDayOffs;
use EnricoDeLazzari\TimeOff\Contracts\HasDayOffsContract;
use EnricoDeLazzari\TimeOff\Models\DayOff;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

// Minimal fake model for testing the trait
class FakeUser extends Model implements HasDayOffsContract
{
    use HasDayOffs;

    protected $table = 'fake_users';

    public $timestamps = false;
}

beforeEach(function () {
    // Create a minimal in-memory table for the fake model
    Schema::create('fake_users', function ($table) {
        $table->id();
    });

    $this->user = FakeUser::create([]);
});

afterEach(function () {
    Schema::drop('fake_users');
});

it('can add a day off to a model', function () {
    $dayOff = $this->user->addDayOff('2026-12-26', 'Ponte aziendale');

    expect($dayOff)->toBeInstanceOf(DayOff::class)
        ->and($dayOff->reason)->toBe('Ponte aziendale')
        ->and($this->user->dayOffs()->count())->toBe(1);
});

it('does not duplicate when adding the same day off twice', function () {
    $this->user->addDayOff('2026-12-26');
    $this->user->addDayOff('2026-12-26', 'Updated reason');

    expect($this->user->dayOffs()->count())->toBe(1)
        ->and($this->user->dayOffs()->first()->reason)->toBe('Updated reason');
});

it('can remove a day off from a model', function () {
    $this->user->addDayOff('2026-12-26');

    $removed = $this->user->removeDayOff('2026-12-26');

    expect($removed)->toBeTrue()
        ->and($this->user->dayOffs()->count())->toBe(0);
});

it('custom day off reduces working days count', function () {
    // 2026-12-28 is a Monday (working day by default)
    $this->user->addDayOff('2026-12-28', 'Bridge day');

    $days = $this->user->workingDaysBetween('2026-12-28', '2026-12-28');

    expect($days)->toBe(0);
});

it('reports a Monday as working day when no custom day offs', function () {
    $days = $this->user->workingDaysBetween('2026-12-28', '2026-12-28');

    expect($days)->toBe(1);
});

it('reports a Saturday as non-working day', function () {
    expect($this->user->isWorkingDay('2026-05-16'))->toBeFalse();
});

it('finds next working day from a Friday', function () {
    $next = $this->user->nextWorkingDay('2026-05-15');

    expect($next->toDateString())->toBe('2026-05-18');
});

it('adds working days correctly', function () {
    $result = $this->user->addWorkingDays('2026-05-15', 1);

    expect($result->toDateString())->toBe('2026-05-18');
});
