<?php

namespace SwitchNetwork\MultiDbModels;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use SwitchNetwork\MultiDbModels\Commands\MultiDbModelsCommand;

class MultiDbModelsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('multi-db-models')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_multi_db_models_table')
            ->hasCommand(MultiDbModelsCommand::class);
    }
}
