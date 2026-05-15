<?php

namespace EnricoDeLazzari\TimeOff\Concerns;

use Carbon\Carbon;
use EnricoDeLazzari\TimeOff\Contracts\HasDayOffsContract;
use EnricoDeLazzari\TimeOff\Facades\TimeOff as TimeOffFacade;
use EnricoDeLazzari\TimeOff\Models\DayOff;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @phpstan-require-extends Model
 *
 * @phpstan-require-implements HasDayOffsContract
 */
trait HasDayOffs
{
    public function dayOffs(): MorphMany
    {
        return $this->morphMany(DayOff::class, 'dayoffable');
    }

    public function addDayOff(string|Carbon $date, ?string $reason = null): DayOff
    {
        return DayOff::updateOrCreate(
            [
                'dayoffable_type' => $this->getMorphClass(),
                'dayoffable_id' => $this->getKey(),
                'date' => Carbon::parse($date)->toDateString(),
            ],
            ['reason' => $reason],
        );
    }

    public function removeDayOff(string|Carbon $date): bool
    {
        return $this->dayOffs()->whereDate('date', Carbon::parse($date))->delete() > 0;
    }

    public function workingDaysBetween(string|Carbon $from, string|Carbon $to): int
    {
        return TimeOffFacade::for($this)->workingDaysBetween($from, $to);
    }

    public function isWorkingDay(string|Carbon $date): bool
    {
        return TimeOffFacade::for($this)->isWorkingDay($date);
    }

    public function nextWorkingDay(string|Carbon $date): Carbon
    {
        return TimeOffFacade::for($this)->nextWorkingDay($date);
    }

    public function addWorkingDays(string|Carbon $date, int $days): Carbon
    {
        return TimeOffFacade::for($this)->addWorkingDays($date, $days);
    }
}
