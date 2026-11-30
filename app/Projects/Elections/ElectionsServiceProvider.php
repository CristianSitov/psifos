<?php

namespace App\Projects\Elections;

use Illuminate\Support\ServiceProvider;

/**
 * Romanian election turnout and results, from AEP's public JSON. Tables live on the "elections"
 * connection; the fetch commands are run by hand while a count is live (nothing is scheduled).
 */
class ElectionsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/resources/views', 'elections');
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');

        // Our changes to Tablar's views win over the package's: no top bar, Highcharts on every page, and
        // Tablar 11's footer (13's prints the Laravel version).
        $this->callAfterResolving('view', function ($view) {
            $view->prependNamespace('tablar', __DIR__.'/resources/views/tablar');
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\Commands\VotingFinals::class,
                Console\Commands\VotingHours2019::class,
                Console\Commands\VotingHours2024::class,
                Console\Commands\VotingHours2025::class,
                Console\Commands\VotingResults2019::class,
                Console\Commands\VotingResults2024::class,
                Console\Commands\VotingResults2025::class,
            ]);
        }
    }
}
