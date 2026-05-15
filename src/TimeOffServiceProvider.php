<?php

namespace EnricoDeLazzari\TimeOff;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class TimeOffServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-time-off')
            ->hasConfigFile()
            ->hasMigration('create_day_offs_table');
    }
}
