/**
 * LENTERA — PWA runtime.
 *
 * Tugas berkas ini:
 * 1. Mendaftarkan service worker `/sw.js` (hanya pada secure context).
 * 2. Menampilkan notifikasi "versi baru tersedia" + tombol muat ulang.
 * 3. Menampilkan banner saat perangkat offline.
 * 4. Menampilkan tombol "Instal Aplikasi" bila browser mendukung
 *    (`beforeinstallprompt`), lalu memicu prompt bawaan browser.
 *
 * Service worker hanya menyimpan halaman publik read-only; area admin selalu
 * network-only sehingga tidak ada data privat tersimpan di perangkat.
 */
const SERVICE_WORKER_URL = '/sw.js';
const OFFLINE_URL = '/offline';

const supportsServiceWorker = 'serviceWorker' in navigator;

const isStandalone = () =>
    window.matchMedia('(display-mode: standalone)').matches ||
    window.navigator.standalone === true;

const setInstallVisible = (visible) => {
    document.querySelectorAll('[data-pwa-install]').forEach((button) => {
        if (visible) {
            button.removeAttribute('hidden');

            return;
        }

        button.setAttribute('hidden', 'hidden');
    });
};

const toggleAttribute = (selector, visible) => {
    document.querySelectorAll(selector).forEach((element) => {
        if (visible) {
            element.removeAttribute('hidden');

            return;
        }

        element.setAttribute('hidden', 'hidden');
    });
};

let reloading = false;

const reloadOnce = () => {
    if (reloading) {
        return;
    }

    reloading = true;
    window.location.reload();
};

const setupUpdatePrompt = (registration) => {
    const showUpdate = () => toggleAttribute('[data-pwa-update]', true);

    const watchWorker = (worker) => {
        if (!worker) {
            return;
        }

        worker.addEventListener('statechange', () => {
            if (worker.state === 'installed' && navigator.serviceWorker.controller) {
                showUpdate();
            }
        });
    };

    if (registration.waiting && navigator.serviceWorker.controller) {
        showUpdate();
    }

    watchWorker(registration.installing);
    registration.addEventListener('updatefound', () => watchWorker(registration.installing));

    document.querySelectorAll('[data-pwa-update-reload]').forEach((button) => {
        button.addEventListener('click', () => {
            const waiting = registration.waiting;

            if (!waiting) {
                reloadOnce();

                return;
            }

            navigator.serviceWorker.addEventListener('controllerchange', reloadOnce, { once: true });
            waiting.postMessage('SKIP_WAITING');
        });
    });

    document.querySelectorAll('[data-pwa-update-dismiss]').forEach((button) => {
        button.addEventListener('click', () => toggleAttribute('[data-pwa-update]', false));
    });
};

const registerServiceWorker = async () => {
    if (!supportsServiceWorker || !window.isSecureContext) {
        return;
    }

    try {
        const registration = await navigator.serviceWorker.register(SERVICE_WORKER_URL, {
            scope: '/',
        });

        setupUpdatePrompt(registration);
    } catch (error) {
        // Registrasi PWA bersifat opsional: kegagalan tidak boleh mengganggu
        // halaman (mis. dibuka lewat HTTP biasa, bukan localhost/HTTPS).
    }
};

const setupInstallPrompt = () => {
    let deferredPrompt = null;

    const buttons = () => document.querySelectorAll('[data-pwa-install]');

    if (isStandalone()) {
        setInstallVisible(false);
    }

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredPrompt = event;

        if (!isStandalone()) {
            setInstallVisible(true);
        }
    });

    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        setInstallVisible(false);
    });

    buttons().forEach((button) => {
        button.addEventListener('click', async () => {
            if (!deferredPrompt) {
                return;
            }

            deferredPrompt.prompt();

            try {
                await deferredPrompt.userChoice;
            } catch (error) {
                // Prompt ditutup tanpa pilihan; tombol tetap tersedia.
            }

            deferredPrompt = null;
        });
    });
};

const setupConnectionStatus = () => {
    const sync = () => {
        const offline = navigator.onLine === false;

        toggleAttribute('[data-pwa-offline-banner]', offline);

        if (!offline && window.location.pathname === OFFLINE_URL) {
            window.location.replace('/');

            return;
        }
    };

    window.addEventListener('online', sync);
    window.addEventListener('offline', sync);

    sync();
};

const init = () => {
    setupInstallPrompt();
    setupConnectionStatus();
    registerServiceWorker();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
