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
    ->withMiddleware(function (Middleware $middleware) {
    $middleware->api(prepend: [
        \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    ]);

    $middleware->alias([
        'abilities'  => \Laravel\Sanctum\Http\Middleware\CheckAbilities::class,
        'ability'    => \Laravel\Sanctum\Http\Middleware\CheckForAnyAbility::class,
        'caissier'   => \App\Http\Middleware\EnsureCaissier::class,
        'admin'      => \App\Http\Middleware\EnsureAdmin::class,
    ]);
})
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
