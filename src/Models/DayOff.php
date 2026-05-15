<?php

namespace EnricoDeLazzari\TimeOff\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class DayOff extends Model
{
    protected $fillable = ['dayoffable_type', 'dayoffable_id', 'date', 'reason'];

    public function dayoffable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeForPeriod(Builder $query, Carbon $from, Carbon $to): Builder
    {
        return $query->whereBetween('date', [$from->toDateString(), $to->toDateString()]);
    }
}
