<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
<<<<<<< HEAD
use App\Http\Middleware\RoleMiddleware;
=======
>>>>>>> origin/main

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
<<<<<<< HEAD
->withMiddleware(function (Middleware $middleware): void {
    $middleware->statefulApi();

    $middleware->alias([
        'role' => RoleMiddleware::class,
    ]);
})
=======
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
>>>>>>> origin/main
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
