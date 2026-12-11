<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class PwaController extends Controller
{
    /**
     * Manifest PWA. Berkas statis di `public/` dilayani langsung web server;
     * rute ini menjadi cadangan (mis. `php artisan serve`) sekaligus memastikan
     * content-type dan cache-control benar.
     */
    public function manifest(): Response
    {
        return $this->publicFile(
            file: 'manifest.webmanifest',
            contentType: 'application/manifest+json',
            cacheControl: 'public, max-age=3600',
        );
    }

    /**
     * Service worker root scope. Tidak boleh di-cache HTTP agar pembaruan
     * langsung terdeteksi browser.
     */
    public function serviceWorker(): Response
    {
        return $this->publicFile(
            file: 'sw.js',
            contentType: 'text/javascript; charset=UTF-8',
            cacheControl: 'no-cache, no-store, must-revalidate',
            headers: ['Service-Worker-Allowed' => '/'],
        );
    }

    /**
     * Halaman fallback saat perangkat offline (di-precache service worker).
     */
    public function offline(): View
    {
        return view('offline');
    }

    /**
     * @param  array<string, string>  $headers
     */
    protected function publicFile(
        string $file,
        string $contentType,
        string $cacheControl,
        array $headers = [],
    ): Response {
        $path = public_path($file);

        abort_unless(is_file($path), 404);

        return response((string) file_get_contents($path), 200, [
            'Content-Type' => $contentType,
            'Cache-Control' => $cacheControl,
            ...$headers,
        ]);
    }
}
