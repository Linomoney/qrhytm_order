<?php

use App\Http\Middleware\CaptureTableFromQr;
use App\Http\Middleware\EnsureCustomerAuthenticated;
use App\Http\Middleware\EnsureRole;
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
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => EnsureRole::class,
            'customer.auth' => EnsureCustomerAuthenticated::class,
            'table.qr' => CaptureTableFromQr::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('owner*')) {
                return route('owner.login');
            }
            if ($request->is('staff*')) {
                return route('staff.login');
            }

            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
