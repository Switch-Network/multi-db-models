<?php

namespace SwitchNetwork\MultiDbModels\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use SwitchNetwork\MultiDbModels\MultiDbModelsServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            MultiDbModelsServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');
    }
}
