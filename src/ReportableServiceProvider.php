<?php

namespace Reportable\Laravel;

use Illuminate\Support\ServiceProvider;

class ReportableServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any package services.
     *
     * @return void
     */
    public function boot()
    {
        // Publish configuration file
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/reportable.php' => config_path('reportable.php'),
            ], 'reportable-config');
        }

        // Load migrations
        // $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Load routes
        // $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        // Load views
        // $this->loadViewsFrom(__DIR__.'/../resources/views', 'reportable');
    }

    /**
     * Register any package services.
     *
     * @return void
     */
    public function register()
    {
        // Merge configuration
        $this->mergeConfigFrom(
            __DIR__.'/../config/reportable.php',
            'reportable'
        );

        // Register package services
        // $this->app->singleton('reportable', function ($app) {
        //     return new Reportable();
        // });
    }
}

