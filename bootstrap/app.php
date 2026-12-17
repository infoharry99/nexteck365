<?php

use App\Http\Middleware\SuperAdminMiddleware;
use App\Http\Middleware\TelecallerMiddleware;
use App\Http\Middleware\TenantIsolationMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'super_admin' => SuperAdminMiddleware::class,
            'tenant' => TenantIsolationMiddleware::class,
            'telecaller' => TelecallerMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'tracking/*',
            'webhooks/*',
            'cpanel-setup/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
