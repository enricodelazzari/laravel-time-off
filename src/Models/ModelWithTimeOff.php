<?php

namespace EnricoDeLazzari\TimeOff\Models;

use EnricoDeLazzari\TimeOff\Concerns\HasDayOffs;
use EnricoDeLazzari\TimeOff\Contracts\HasDayOffsContract;
use Illuminate\Database\Eloquent\Model;

abstract class ModelWithTimeOff extends Model implements HasDayOffsContract
{
    use HasDayOffs;
}
