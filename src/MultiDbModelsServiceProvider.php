<?php

namespace SwitchNetwork\MultiDbModels;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class MultiDbModelsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('multi-db-models')
            ->hasConfigFile();
    }
}
