<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddSecurityHeaders
{
    /**
     * Tambahkan header keamanan pada setiap respons web.
     *
     * CSP memakai 'unsafe-inline'/'unsafe-eval' karena Alpine.js dan skrip
     * Chart.js masih ditulis inline; directive lain tetap membatasi frame,
     * object, base URL, dan form ke origin aplikasi sendiri.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if (! $response->headers->has('Content-Security-Policy')) {
            $response->headers->set(
                'Content-Security-Policy',
                $this->contentSecurityPolicy($request->isSecure()),
            );
        }

        return $response;
    }

    /**
     * Content-Security-Policy dasar; origin Vite dev hanya diizinkan di lokal.
     */
    protected function contentSecurityPolicy(bool $secure): string
    {
        $devSources = app()->environment('local')
            ? ' http://localhost:5173 http://127.0.0.1:5173 ws://localhost:5173 ws://127.0.0.1:5173'
            : '';

        $directives = [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'none'",
            "form-action 'self'",
            "img-src 'self' data:",
            "font-src 'self' data:",
            "style-src 'self' 'unsafe-inline'".$devSources,
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'".$devSources,
            "connect-src 'self'".$devSources,
        ];

        if ($secure) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}
