<?php

namespace App\Providers;

use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Preserve mixed-case Windows environment variables (e.g. SystemRoot)
        // so `php artisan serve` does not fail with Winsock "Failed to listen (reason: ?)".
        ServeCommand::$passthroughVariables = array_values(array_unique(array_merge(
            ServeCommand::$passthroughVariables,
            ['SystemRoot', 'Path', 'PHPRC', 'ComSpec', 'COMSPEC', 'windir', 'WINDIR']
        )));
    }
}
