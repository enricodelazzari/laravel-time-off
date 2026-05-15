<?php

namespace EnricoDeLazzari\TimeOff;

use Carbon\Carbon;
use EnricoDeLazzari\TimeOff\Contracts\HasDayOffsContract;
use EnricoDeLazzari\TimeOff\Support\WorkingDaysCalculator;
use Illuminate\Support\Collection;

class TimeOff
{
    private WorkingDaysCalculator $calculator;

    public function __construct()
    {
        $this->calculator = $this->makeCalculator(collect());
    }

    public function for(HasDayOffsContract $model): static
    {
        $clone = clone $this;
        $clone->calculator = $this->makeCalculator($model->dayOffs()->pluck('date'));

        return $clone;
    }

    public function workingDaysBetween(string|Carbon $from, string|Carbon $to): int
    {
        return $this->calculator->countBetween(Carbon::parse($from), Carbon::parse($to));
    }

    public function isWorkingDay(string|Carbon $date): bool
    {
        return $this->calculator->isWorkingDay(Carbon::parse($date));
    }

    public function nextWorkingDay(string|Carbon $date): Carbon
    {
        return $this->calculator->nextWorkingDay(Carbon::parse($date));
    }

    public function addWorkingDays(string|Carbon $date, int $days): Carbon
    {
        return $this->calculator->addWorkingDays(Carbon::parse($date), $days);
    }

    /** @param Collection<int, string> $customOffs */
    private function makeCalculator(Collection $customOffs): WorkingDaysCalculator
    {
        return new WorkingDaysCalculator(
            country: config('time-off.country', 'it'),
            workingDays: config('time-off.working_days', [1, 2, 3, 4, 5]),
            customOffs: $customOffs,
        );
    }
}
