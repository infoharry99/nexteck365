<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // If requesting cPanel setup or running without database tables, force file session & cache
        if (isset($_SERVER['REQUEST_URI']) && str_contains($_SERVER['REQUEST_URI'], 'cpanel-setup')) {
            config([
                'session.driver' => 'file',
                'cache.default' => 'file',
            ]);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Safe database check: if session driver is database but 'sessions' table does not exist yet (pre-migration), fallback gracefully to file driver
        try {
            if (config('session.driver') === 'database') {
                if (!Schema::hasTable('sessions')) {
                    config(['session.driver' => 'file']);
                }
            }
            if (config('cache.default') === 'database') {
                if (!Schema::hasTable('cache')) {
                    config(['cache.default' => 'file']);
                }
            }
        } catch (\Throwable $e) {
            config([
                'session.driver' => 'file',
                'cache.default' => 'file',
            ]);
        }
    }
}
