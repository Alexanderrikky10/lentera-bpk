@props(['title' => null, 'subtitle' => null])

@php
    $menu = [
        ['label' => 'Ringkasan', 'route' => 'pemantau.index', 'active' => 'pemantau.index'],
        ['label' => 'Berita', 'route' => 'pemantau.news.index', 'active' => 'pemantau.news.*'],
        ['label' => 'Analisis', 'route' => 'pemantau.analysis', 'active' => 'pemantau.analysis'],
        ['label' => 'Trend', 'route' => 'pemantau.trend', 'active' => 'pemantau.trend'],
        ['label' => 'Clustering', 'route' => 'pemantau.clustering', 'active' => 'pemantau.clustering'],
        ['label' => 'Lensa', 'route' => 'pemantau.lensa.index', 'active' => 'pemantau.lensa.*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/icons/favicon-16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon.png">
    <x-pwa-head />
    <title>{{ $title ? $title.' — '.config('app.name') : config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/public-motion.js', 'resources/js/pwa.js'])
</head>
<body class="min-h-screen bg-[#f4f7fc] text-ink antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-30 border-b border-white/10 bg-[#04357f] text-white shadow-sm">
            <div
                x-data="{ menuOpen: false }"
                x-on:keydown.escape.window="menuOpen = false"
                class="mx-auto flex w-full max-w-7xl flex-wrap items-center gap-x-4 gap-y-2 px-4 py-3 sm:px-6"
            >
                <a href="{{ route('landing') }}" class="flex min-w-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-brand p-[5px] ring-1 ring-white/25">
                        <svg viewBox="96 40 320 460" class="h-full w-full" aria-hidden="true" focusable="false">
                            <defs>
                                <mask id="lentera-mark-monitor">
                                    <rect x="96" y="40" width="320" height="460" fill="#fff"/>
                                    <circle cx="256" cy="92" r="24" fill="#000"/>
                                    <rect x="136" y="196" width="240" height="232" rx="24" fill="#000"/>
                                </mask>
                            </defs>
                            <g fill="#ffffff" mask="url(#lentera-mark-monitor)">
                                <circle cx="256" cy="92" r="44"/>
                                <rect x="184" y="124" width="144" height="40" rx="12"/>
                                <rect x="104" y="164" width="304" height="296" rx="44"/>
                                <rect x="152" y="460" width="208" height="32" rx="12"/>
                            </g>
                            <rect x="144" y="200" width="84" height="84" rx="14" fill="#FDB715"/>
                            <rect x="284" y="200" width="84" height="84" rx="14" fill="#ffffff"/>
                            <rect x="144" y="340" width="84" height="84" rx="14" fill="#ffffff"/>
                            <rect x="284" y="340" width="84" height="84" rx="14" fill="#ffffff"/>
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-[13px] font-bold leading-tight tracking-[0.22em]">LENTERA</span>
                        <span class="block truncate text-[10px] text-white/55">BPK RI Perwakilan Kalbar</span>
                    </span>
                </a>

                <nav class="hidden gap-1 lg:ml-4 lg:flex lg:w-auto" aria-label="Menu pemantauan">
                    @foreach ($menu as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'shrink-0 rounded-lg px-3 py-1.5 text-[12.5px] transition',
                                'bg-white/15 font-semibold text-white' => request()->routeIs($item['active']),
                                'font-medium text-white/65 hover:bg-white/10 hover:text-white' => ! request()->routeIs($item['active']),
                            ])
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="ml-auto flex items-center gap-2">
                    <span class="hidden items-center gap-1.5 rounded-full border border-gold/40 bg-gold/15 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-gold sm:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-gold"></span>
                        Baca saja
                    </span>

                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 rounded-full bg-gold px-3.5 py-1.5 text-[11.5px] font-bold text-[#3a2c00] transition hover:bg-[#ffc73f]">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-full border border-white/30 bg-white/10 px-3.5 py-1.5 text-[11.5px] font-semibold text-white transition hover:bg-white/20">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                            Masuk
                        </a>
                    @endauth

                    {{-- Tombol menu: hanya tampil di layar kecil --}}
                    <button
                        type="button"
                        x-on:click="menuOpen = ! menuOpen"
                        x-bind:aria-expanded="menuOpen ? 'true' : 'false'"
                        aria-controls="monitor-menu"
                        aria-label="Buka menu pemantauan"
                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/25 bg-white/10 text-white transition hover:bg-white/20 active:scale-95 lg:hidden"
                    >
                        <svg x-show="! menuOpen" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="menuOpen" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Menu pemantauan yang bisa dibuka-tutup di layar kecil --}}
                <div
                    id="monitor-menu"
                    x-show="menuOpen"
                    x-cloak
                    x-transition:enter="transition duration-150 ease-out"
                    x-transition:enter-start="-translate-y-1 opacity-0"
                    x-transition:enter-end="translate-y-0 opacity-100"
                    x-transition:leave="transition duration-100 ease-in"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="order-3 w-full lg:hidden"
                >
                    <nav class="mt-1 grid grid-cols-2 gap-1.5" aria-label="Menu pemantauan">
                        @foreach ($menu as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                @class([
                                    'rounded-lg border px-3 py-2 text-[12.5px] transition',
                                    'border-gold/50 bg-gold/20 font-semibold text-white' => request()->routeIs($item['active']),
                                    'border-white/15 bg-white/5 font-medium text-white/75 hover:bg-white/10 hover:text-white' => ! request()->routeIs($item['active']),
                                ])
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div data-motion-reveal class="min-w-0">
                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.22em] text-brand/70">Pemantauan Publik</p>
                    <h1 class="mt-1 truncate text-2xl font-bold tracking-tight text-ink">{{ $title }}</h1>

                    @if ($subtitle)
                        <p class="mt-1 text-[13px] text-muted">{{ $subtitle }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('landing') }}" class="btn-secondary">Beranda</a>
                </div>
            </div>

            <div data-motion-reveal class="mb-5 flex items-start gap-2 rounded-xl border border-brand/15 bg-brand/[0.04] px-3.5 py-2.5 text-[12px] leading-relaxed text-brand">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
                <p>Mode pemantau publik — data hanya bisa dilihat. Tidak ada tambah, ubah, atau hapus di area ini.</p>
            </div>

            {{ $slot }}
        </main>

        <footer class="border-t border-line bg-white">
            <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-4 text-[11.5px] text-muted-soft sm:px-6">
                <p>© {{ now()->year }} BPK RI Perwakilan Provinsi Kalimantan Barat</p>
                <p>LENTERA — Lensa Tren dan Analisis Pemberitaan · Mode baca-saja</p>
            </div>
        </footer>
    </div>

    <x-pwa-status />
</body>
</html>

