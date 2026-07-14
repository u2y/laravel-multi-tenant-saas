<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([
            'tenant' => \App\Http\Middleware\TenantMiddleware::class,
            'tenant.auth' => \App\Http\Middleware\TenantAuthMiddleware::class,
        ]);

        // 👇 Ye add karo
        $middleware->redirectGuestsTo(function (Request $request) {

            if ($request->route('schema')) {
                return route('tenant.login', [
                    'schema' => $request->route('schema')
                ]);
            }

            return route('login');
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();