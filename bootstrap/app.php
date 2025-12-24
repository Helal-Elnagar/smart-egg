<?php

use App\Http\Middleware\ForceHttps;
use App\Http\Middleware\SetLocale;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Modules\Setting\App\Http\Middleware\OptionalSanctumMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Apply SetLocale and ForceHttps globally to all web routes
        $middleware->web(prepend: [
            ForceHttps::class,
        ], append: [
            SetLocale::class,
        ]);

        $middleware->api(prepend: [
            ForceHttps::class,
        ], append: [
            SetLocale::class,
        ]);

        // Register middleware aliases
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'OptionalSanctumMiddleware' => OptionalSanctumMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            if ($request->is('supplier*')) {
                return redirect()->guest(route('supplier.auth.login'));
            }

            return redirect()->guest(route('login'));
        });
    })->create();
