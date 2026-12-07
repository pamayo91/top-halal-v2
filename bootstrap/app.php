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
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['password.change.required' => \App\Http\Middleware\RequirePasswordChange::class, 'admin' => \App\Http\Middleware\EnsureAdmin::class]);
        $middleware->append(\App\Http\Middleware\CanonicaliseFrontController::class);
        $middleware->append(\App\Http\Middleware\RedirectProductionPreview::class);
        $middleware->append(\App\Http\Middleware\CanonicalisePublicUrl::class);
        $middleware->append(\App\Http\Middleware\ResolveLegacyRedirect::class);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
