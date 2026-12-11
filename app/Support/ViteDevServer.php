<?php

namespace App\Support;

/**
 * Asal (origin) server pengembangan Vite untuk CSP.
 *
 * Saat `npm run dev` berjalan, Laravel menulis URL server ke `public/hot`.
 * URL itu bisa memakai `localhost`, `127.0.0.1`, atau `[::1]` tergantung cara
 * Vite mengikat host. CSP tidak boleh menebak alamat tersebut: bila origin
 * sebenarnya tidak diizinkan, browser memblokir CSS/JS dev dan halaman tampil
 * tanpa gaya. Karena itu daftar origin dibaca dari berkas `hot`.
 */
final class ViteDevServer
{
    /**
     * Origin default bila berkas `hot` belum/tidak tersedia.
     *
     * @var array<int, string>
     */
    public const DEFAULT_ORIGINS = [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ];

    /**
     * Origin server dev yang sedang berjalan (default + isi berkas `hot`).
     *
     * @return array<int, string>
     */
    public static function origins(?string $hotFile = null): array
    {
        $origins = self::DEFAULT_ORIGINS;
        $hotFile ??= public_path('hot');

        if (! is_file($hotFile)) {
            return $origins;
        }

        $origin = self::originFromUrl((string) file_get_contents($hotFile));

        if ($origin !== null) {
            $origins[] = $origin;
        }

        return array_values(array_unique($origins));
    }

    /**
     * Normalisasi URL server dev menjadi origin `scheme://host[:port]`.
     *
     * Literal IPv6 (mis. `http://[::1]:5173`) sengaja ditolak: Chromium menganggap
     * token tersebut sumber CSP **tidak valid**, sehingga seluruh daftar sumber
     * ditolak dan CSS/JS dev ikut diblokir. Vite dikunci ke `127.0.0.1` pada
     * `vite.config.js`; bila `public/hot` memakai IPv6, origin itu diabaikan.
     */
    public static function originFromUrl(string $url): ?string
    {
        $parts = parse_url(trim($url));

        if (! is_array($parts) || blank($parts['host'] ?? null)) {
            return null;
        }

        // Host IPv6 selalu berbentuk `[::1]` / `[::]` — tidak bisa dipakai di CSP.
        if (str_contains($parts['host'], ':') || str_contains($parts['host'], '[')) {
            return null;
        }

        $scheme = $parts['scheme'] ?? 'http';

        return $scheme.'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
    }

    /**
     * Origin beserta padanan WebSocket-nya (HMR Vite).
     *
     * @return array<int, string>
     */
    public static function sources(?string $hotFile = null): array
    {
        $sources = [];

        foreach (self::origins($hotFile) as $origin) {
            $sources[] = $origin;
            $sources[] = str_starts_with($origin, 'https://')
                ? 'wss://'.substr($origin, 8)
                : 'ws://'.substr($origin, 7);
        }

        return array_values(array_unique($sources));
    }
}
