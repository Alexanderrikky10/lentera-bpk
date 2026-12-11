<?php

use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsActive;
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
            'role' => EnsureUserHasRole::class,
        ]);

        // Header keamanan untuk seluruh respons.
        $middleware->append(AddSecurityHeaders::class);

        // Cabut sesi akun yang sudah dinonaktifkan pada setiap request web.
        $middleware->web(append: [
            EnsureUserIsActive::class,
        ]);

        // Railway (seperti proxy/load balancer lain) mengakhiri TLS sebelum
        // request mencapai container. Percayai header X-Forwarded-* agar
        // Request::isSecure(), URL aset, cookie sesi, dan HSTS memakai https.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
