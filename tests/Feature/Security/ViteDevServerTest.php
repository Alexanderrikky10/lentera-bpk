<?php

use App\Support\ViteDevServer;

it('normalises a vite dev server url into an origin', function (string $url, ?string $expected) {
    expect(ViteDevServer::originFromUrl($url))->toBe($expected);
})->with([
    // Literal IPv6 bukan sumber CSP yang valid → wajib diabaikan.
    'ipv6 loopback ditolak' => ['http://[::1]:5173', null],
    'ipv6 wildcard ditolak' => ['http://[::]:5173', null],
    'ipv4 loopback' => ['http://127.0.0.1:5173', 'http://127.0.0.1:5173'],
    'localhost' => ['http://localhost:5173', 'http://localhost:5173'],
    'spasi & garis miring akhir' => ['  http://localhost:5173/  ', 'http://localhost:5173'],
    'https tanpa port' => ['https://dev.lentera.test', 'https://dev.lentera.test'],
    'bukan url' => ['bukan-url', null],
    'kosong' => ['', null],
]);

it('adds the running vite dev server origin from the hot file', function () {
    $hot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lentera-vite-hot-'.uniqid();

    file_put_contents($hot, 'http://127.0.0.1:5173');

    try {
        $origins = ViteDevServer::origins($hot);
        $sources = ViteDevServer::sources($hot);
    } finally {
        @unlink($hot);
    }

    expect($origins)
        ->toContain('http://127.0.0.1:5173')
        ->toContain('http://localhost:5173')
        ->and($origins)->toBe(array_values(array_unique($origins)))
        ->and($sources)->toContain('ws://127.0.0.1:5173')
        ->and($sources)->toContain('ws://localhost:5173');
});

it('never emits an ipv6 literal from the hot file into csp sources', function () {
    $hot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lentera-vite-hot-'.uniqid();

    file_put_contents($hot, 'http://[::1]:5173');

    try {
        $sources = ViteDevServer::sources($hot);
    } finally {
        @unlink($hot);
    }

    expect(implode(' ', $sources))->not->toContain('[::1]')
        ->and($sources)->toBe([
            'http://localhost:5173', 'ws://localhost:5173',
            'http://127.0.0.1:5173', 'ws://127.0.0.1:5173',
        ]);
});

it('falls back to the default origins when the hot file is missing', function () {
    $missing = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lentera-hot-tidak-ada-'.uniqid();

    expect(ViteDevServer::origins($missing))
        ->toBe(['http://localhost:5173', 'http://127.0.0.1:5173'])
        ->and(ViteDevServer::sources($missing))
        ->toContain('ws://127.0.0.1:5173');
});
