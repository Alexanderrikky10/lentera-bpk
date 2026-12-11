<?php

use App\Models\User;

it('renders the offline fallback page without indexing it', function () {
    $this->get('/offline')
        ->assertOk()
        ->assertSee('Anda sedang offline')
        ->assertSee('Mode pemantau')
        ->assertSee('LENTERA')
        ->assertSee('<meta name="robots" content="noindex">', false)
        ->assertSee('Coba lagi');
});

it('serves a valid web app manifest', function () {
    $response = $this->get('/manifest.webmanifest');

    $response->assertOk()->assertHeader('Content-Type', 'application/manifest+json');

    $manifest = json_decode((string) $response->getContent(), true);

    expect($manifest)->toBeArray()
        ->and($manifest['short_name'])->toBe('LENTERA')
        ->and($manifest['lang'])->toBe('id')
        ->and($manifest['start_url'])->toBe('/')
        ->and($manifest['scope'])->toBe('/')
        ->and($manifest['display'])->toBe('standalone')
        ->and($manifest['theme_color'])->toBe('#004AAD')
        ->and($manifest['background_color'])->toBe('#FFFFFF');

    $icons = collect($manifest['icons']);

    expect($icons->pluck('sizes')->all())
        ->toContain('192x192')
        ->toContain('512x512');

    expect($icons->pluck('purpose'))->toContain('maskable');

    foreach ($manifest['icons'] as $icon) {
        expect(public_path(ltrim($icon['src'], '/')))->toBeFile();
    }
});

it('serves the service worker without http caching', function () {
    $response = $this->get('/sw.js');

    $response->assertOk()
        ->assertHeader('Content-Type', 'text/javascript; charset=UTF-8')
        ->assertHeader('Service-Worker-Allowed', '/');

    expect((string) $response->headers->get('Cache-Control'))->toContain('no-cache');

    $script = (string) $response->getContent();

    expect($script)->toContain("const VERSION = 'lentera-v1'")
        ->and($script)->toContain("const OFFLINE_URL = '/offline'")
        ->and($script)->toContain("pathname.startsWith('/pemantau/')")
        ->and($script)->toContain("pathname.startsWith('/build/')")
        ->and($script)->toContain('SKIP_WAITING')
        ->and($script)->toContain('CLEAR_CACHES')
        ->and($script)->toContain('new URL(match[1], self.location.origin).pathname')
        ->and($script)->toContain("request.headers.has('range')");
});

it('links the manifest, theme color, and pwa status on public layouts', function () {
    foreach (['/', '/login', '/pemantau/berita'] as $path) {
        $this->get($path)
            ->assertOk()
            ->assertSee('<link rel="manifest" href="/manifest.webmanifest">', false)
            ->assertSee('<meta name="theme-color" content="#004AAD">', false)
            ->assertSee('<meta name="apple-mobile-web-app-title" content="LENTERA">', false)
            ->assertSee('data-pwa-offline-banner', false)
            ->assertSee('data-pwa-update', false);
    }
});

it('registers the pwa script and manifest in the admin layout', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)->get('/dashboard')
        ->assertOk()
        ->assertSee('<link rel="manifest" href="/manifest.webmanifest">', false)
        ->assertSee('<meta name="theme-color" content="#004AAD">', false)
        ->assertSee('data-pwa-offline-banner', false);
});

it('offers the install button on the landing page and login screen', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('data-pwa-install', false)
        ->assertSee('Instal Aplikasi');

    $this->get('/login')
        ->assertOk()
        ->assertSee('data-pwa-install', false)
        ->assertSee('Instal Aplikasi');
});

it('allows same-origin service workers and manifests in the csp', function () {
    $csp = (string) $this->get('/')->headers->get('Content-Security-Policy');

    expect($csp)->toContain("worker-src 'self'")
        ->and($csp)->toContain("manifest-src 'self'");
});
