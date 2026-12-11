/**
 * LENTERA — service worker (vanilla, tanpa package tambahan).
 *
 * Strategi cache:
 * - Aset statis (/build, /icons, /fonts)  : cache-first  → aset immutable & cepat.
 * - Halaman publik (/, /pemantau*)        : network-first → data terbaru diutamakan,
 *                                           fallback cache terakhir / halaman offline.
 * - Navigasi area admin/privat            : network-only  → bila offline tampilkan /offline,
 *                                           tidak pernah menyimpan HTML admin.
 * - Permintaan lain (XHR, ekspor, berkas Lensa privat, /search)
 *                                         : bypass (langsung ke jaringan).
 */
const VERSION = 'lentera-v1';

const SHELL_CACHE = `${VERSION}-shell`;
const PAGE_CACHE = `${VERSION}-pages`;
const ASSET_CACHE = `${VERSION}-assets`;

const OFFLINE_URL = '/offline';

const SHELL_ASSETS = [
    OFFLINE_URL,
    '/manifest.webmanifest',
    '/favicon.ico',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/maskable-512.png',
    '/icons/apple-touch-icon.png',
];

const MAX_PAGE_ENTRIES = 30;

/** Halaman publik read-only yang boleh dipakai saat offline. */
const isPublicPage = (pathname) =>
    pathname === '/' || pathname === '/pemantau' || pathname.startsWith('/pemantau/');

/** Aset statis hasil build, ikon, dan font. */
const isStaticAsset = (pathname) =>
    pathname.startsWith('/build/') ||
    pathname.startsWith('/icons/') ||
    pathname.startsWith('/fonts/') ||
    pathname === '/favicon.ico';

/** Hapus entri cache paling lama agar penyimpanan tidak tumbuh tanpa batas. */
const trimCache = async (cacheName, maxEntries) => {
    const cache = await caches.open(cacheName);
    const keys = await cache.keys();

    if (keys.length <= maxEntries) {
        return;
    }

    await Promise.all(keys.slice(0, keys.length - maxEntries).map((key) => cache.delete(key)));
};

/** Halaman fallback wajib tersedia karena di-precache saat install. */
const offlineFallback = async () => {
    const cache = await caches.open(SHELL_CACHE);
    const cached = await cache.match(OFFLINE_URL);

    return cached || Response.error();
};

/** Precahce shell + CSS/JS yang dipakai halaman offline agar tetap bergaya. */
const precacheShell = async () => {
    const shell = await caches.open(SHELL_CACHE);

    await Promise.allSettled(
        SHELL_ASSETS.map((url) => shell.add(new Request(url, { cache: 'reload' }))),
    );

    const offlinePage = await shell.match(OFFLINE_URL);

    if (!offlinePage) {
        return;
    }

    const html = await offlinePage.clone().text();

    // CSS/JS hasil build dirujuk sebagai URL absolut (mis. http://host/build/...),
    // jadi dinormalkan ke pathname agar kunci cache sama dengan permintaan halaman.
    const paths = Array.from(
        html.matchAll(/(?:href|src)="([^"]*\/build\/[^"]+)"/g),
        (match) => {
            try {
                return new URL(match[1], self.location.origin).pathname;
            } catch (error) {
                return null;
            }
        },
    ).filter((path) => typeof path === 'string' && path.startsWith('/build/'));

    if (paths.length === 0) {
        return;
    }

    const assetCache = await caches.open(ASSET_CACHE);

    await Promise.allSettled(
        [...new Set(paths)].map((path) => assetCache.add(new Request(path, { cache: 'reload' }))),
    );
};

self.addEventListener('install', (event) => {
    event.waitUntil(
        precacheShell()
            .catch(() => undefined)
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        (async () => {
            const keys = await caches.keys();
            const stale = keys.filter(
                (key) => key.startsWith('lentera-') && !key.startsWith(`${VERSION}-`),
            );

            await Promise.all(stale.map((key) => caches.delete(key)));
            await self.clients.claim();
        })(),
    );
});

self.addEventListener('message', (event) => {
    const data = event.data;

    if (data === 'SKIP_WAITING') {
        self.skipWaiting();
    }

    if (data === 'CLEAR_CACHES') {
        event.waitUntil(
            (async () => {
                const keys = await caches.keys();

                await Promise.all(
                    keys
                        .filter((key) => key.startsWith('lentera-'))
                        .map((key) => caches.delete(key)),
                );
            })(),
        );
    }
});


/** Halaman publik: ambil dari jaringan, simpan salinan, pakai cache bila offline. */
const networkFirstPage = async (request) => {
    const cache = await caches.open(PAGE_CACHE);

    try {
        const response = await fetch(request);

        if (response.ok && response.type === 'basic') {
            await cache.put(request, response.clone());
            await trimCache(PAGE_CACHE, MAX_PAGE_ENTRIES);
        }

        return response;
    } catch (error) {
        const cached = await cache.match(request);

        return cached || offlineFallback();
    }
};

/** Aset statis: cache-first, simpan hasil unduhan pertama. */
const cacheFirstAsset = async (request) => {
    const cache = await caches.open(ASSET_CACHE);
    const cached = await cache.match(request);

    if (cached) {
        return cached;
    }

    const response = await fetch(request);

    if (response.ok) {
        await cache.put(request, response.clone());
    }

    return response;
};

self.addEventListener('fetch', (event) => {
    const { request } = event;

    // Hanya GET same-origin; permintaan tulis, lintas origin, atau ber-header
    // otorisasi/range (mis. video Lensa) langsung diteruskan ke jaringan.
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    if (url.origin !== self.location.origin) {
        return;
    }

    if (request.headers.has('range') || request.headers.has('authorization')) {
        return;
    }

    // Skrip service worker sendiri tidak pernah di-cache agar pembaruan terdeteksi.
    if (url.pathname === '/sw.js') {
        return;
    }

    if (request.mode === 'navigate') {
        if (isPublicPage(url.pathname)) {
            event.respondWith(networkFirstPage(request));

            return;
        }

        // Navigasi admin/privat: tanpa cache, fallback halaman offline.
        event.respondWith(fetch(request).catch(() => offlineFallback()));

        return;
    }

    if (url.pathname === OFFLINE_URL || isStaticAsset(url.pathname)) {
        event.respondWith(cacheFirstAsset(request));
    }
});

