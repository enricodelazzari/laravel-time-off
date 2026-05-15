<?php

namespace EnricoDeLazzari\TimeOff\Support;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Spatie\Holidays\Holidays;

class WorkingDaysCalculator
{
    /** @var array<int, Collection<int, string>> */
    private array $holidaysCache = [];

    /**
     * @param  array<int>  $workingDays  Carbon dayOfWeek values (0=Sun … 6=Sat)
     * @param  Collection<int, string>  $customOffs  Date strings "YYYY-MM-DD"
     */
    public function __construct(
        private readonly string $country,
        private readonly array $workingDays,
        private readonly Collection $customOffs,
    ) {}

    public function countBetween(Carbon $start, Carbon $end): int
    {
        $current = $start->copy()->startOfDay();
        $end = $end->copy()->startOfDay();
        $count = 0;

        while ($current->lte($end)) {
            if ($this->isWorkingDay($current)) {
                $count++;
            }
            $current->addDay();
        }

        return $count;
    }

    public function isWorkingDay(Carbon $date): bool
    {
        return in_array($date->dayOfWeek, $this->workingDays, strict: true)
            && ! $this->isHoliday($date)
            && ! $this->customOffs->contains($date->toDateString());
    }

    public function nextWorkingDay(Carbon $date): Carbon
    {
        $next = $date->copy()->addDay();

        while (! $this->isWorkingDay($next)) {
            $next->addDay();
        }

        return $next;
    }

    public function addWorkingDays(Carbon $date, int $days): Carbon
    {
        $current = $date->copy();
        $added = 0;

        while ($added < $days) {
            $current->addDay();
            if ($this->isWorkingDay($current)) {
                $added++;
            }
        }

        return $current;
    }

    /** @return Collection<int, string> */
    public function holidaysForYear(int $year): Collection
    {
        return $this->holidaysCache[$year] ??= collect(Holidays::for(country: $this->country, year: $year)->get())
            ->map(fn ($holiday) => $holiday->date->toDateString())
            ->values();
    }

    private function isHoliday(Carbon $date): bool
    {
        return $this->holidaysForYear($date->year)->contains($date->toDateString());
    }
}
