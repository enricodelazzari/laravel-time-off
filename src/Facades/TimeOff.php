<?php

namespace EnricoDeLazzari\TimeOff\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \EnricoDeLazzari\TimeOff\TimeOff
 */
class TimeOff extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \EnricoDeLazzari\TimeOff\TimeOff::class;
    }
}
