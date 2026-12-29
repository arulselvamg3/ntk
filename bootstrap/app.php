<?php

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
        $middleware->web(append: [\App\Http\Middleware\SetLocale::class]);
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
            'cadre' => \App\Http\Middleware\EnsureCadre::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        // Signed-in cadres who open the portal sign-in or register page go to their dashboard.
        $middleware->redirectUsersTo(fn () => route('portal.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
