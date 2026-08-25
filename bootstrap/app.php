<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckUserStatus;
<<<<<<< HEAD
use App\Http\Middleware\CheckRole;
=======
use App\Http\Middleware\RoleMiddleware;
>>>>>>> 0c703b4c9bee7ee22296c97d3f05047a57c06996

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
<<<<<<< HEAD
            'user.active' => CheckUserStatus::class,
            'role' =>CheckRole::class
=======
            'user.active'   => CheckUserStatus::class,
            'role'          => RoleMiddleware::class,
>>>>>>> 0c703b4c9bee7ee22296c97d3f05047a57c06996
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
