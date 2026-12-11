<?php

namespace App\Http\Middleware;

use App\Support\ViteDevServer;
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
     *
     * Origin diambil dari `public/hot` (lihat ViteDevServer) agar Vite yang
     * mengikat host ke `localhost`, `127.0.0.1`, atau `[::1]` tetap diizinkan
     * dan aset CSS/JS dev tidak diblokir browser.
     */
    protected function contentSecurityPolicy(bool $secure): string
    {
        $devSources = app()->environment('local')
            ? ' '.implode(' ', ViteDevServer::sources())
            : '';

        $directives = [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'none'",
            "form-action 'self'",
            "img-src 'self' data:".$devSources,
            "font-src 'self' data:".$devSources,
            "style-src 'self' 'unsafe-inline'".$devSources,
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'".$devSources,
            "connect-src 'self'".$devSources,
            // PWA: service worker & manifest hanya dari origin aplikasi sendiri.
            "worker-src 'self'".$devSources,
            "manifest-src 'self'",
        ];

        if ($secure) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}
