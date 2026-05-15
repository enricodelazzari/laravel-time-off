<?php

namespace EnricoDeLazzari\TimeOff\Contracts;

use Carbon\Carbon;
use EnricoDeLazzari\TimeOff\Models\DayOff;
use Illuminate\Database\Eloquent\Relations\MorphMany;

interface HasDayOffsContract
{
    public function dayOffs(): MorphMany;

    public function addDayOff(string|Carbon $date, ?string $reason = null): DayOff;

    public function removeDayOff(string|Carbon $date): bool;

    public function workingDaysBetween(string|Carbon $from, string|Carbon $to): int;

    public function isWorkingDay(string|Carbon $date): bool;

    public function nextWorkingDay(string|Carbon $date): Carbon;

    public function addWorkingDays(string|Carbon $date, int $days): Carbon;
}
