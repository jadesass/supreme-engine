<?php

namespace Kernery\Main\Providers;

use Illuminate\Foundation\Console\AboutCommand;
use Kernery\Main\Commands\AppCleanupCommand;
use Kernery\Main\Commands\CleanupLogCommand;
use Kernery\Main\Commands\ExportDatabaseCommand;
use Kernery\Main\Commands\FetchAndLoadFontCommand;
use Kernery\Main\Commands\ImportDatabaseCommand;
use Kernery\Main\Commands\InstallAppCommand;
use Kernery\Main\Commands\OptimizeCacheCommand;
use Kernery\Main\Supports\ServiceProvider;

class CommandServiceProvider extends ServiceProvider
{
    public function boot()
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->commands([
            CleanupLogCommand::class,
            ExportDatabaseCommand::class,
            AppCleanupCommand::class,
            ImportDatabaseCommand::class,
            FetchAndLoadFontCommand::class,
            OptimizeCacheCommand::class,
            InstallAppCommand::class,
        ]);

        AboutCommand::add('About Kernery', fn () => [
            'Core version' => get_core_version(),
            'App version' => env('APP_VERSION', '0.1.0'),
        ]);
    }
}
