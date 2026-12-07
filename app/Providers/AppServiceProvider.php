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
        // When running `php artisan serve` on Windows, Laravel only forwards a
        // fixed list of environment variables to the PHP development server.
        // The list is case-sensitive, but Windows spells this variable
        // "SystemRoot" (and "windir") instead of "SYSTEMROOT". Without it,
        // PHP cannot bind to the requested port and the command fails with
        // "Failed to listen on 127.0.0.1:8000 (reason: ?)".
        ServeCommand::$passthroughVariables = array_merge(
            ServeCommand::$passthroughVariables,
            ['SystemRoot', 'windir']
        );
    }
}
