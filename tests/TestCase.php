<?php

namespace Reportable\Laravel\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Reportable\Laravel\ReportableServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app)
    {
        return [
            ReportableServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        // Setup default configuration
        // $app['config']->set('database.default', 'testing');
    }
}

