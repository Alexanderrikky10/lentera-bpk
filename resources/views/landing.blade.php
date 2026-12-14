@php
    $format = fn(int $value) => number_format($value, 0, ',', '.');
    $stats = [
        ['label' => 'Berita terarsip', 'value' => $format((int) $summary['total'])],
        ['label' => 'Media pemantauan', 'value' => $format((int) $summary['media'])],
        ['label' => 'Isu terpantau', 'value' => $format((int) $summary['issues'])],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="LENTERA — Lensa Tren dan Analisis Pemberitaan BPK RI Perwakilan Provinsi Kalimantan Barat.">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/icons/favicon-16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon.png">
    <x-pwa-head />
    <title>LENTERA — Lensa Tren dan Analisis Pemberitaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/public-motion.js', 'resources/js/pwa.js'])
</head>

<body class="min-h-screen bg-[#04357f] text-white antialiased">
    <div class="landing-bg relative flex min-h-screen flex-col overflow-hidden">
        {{-- Dekorasi latar: lingkaran kuning dan bidang transparan seperti referensi --}}
        <span aria-hidden="true"
            class="deco-float pointer-events-none absolute -left-28 -top-32 h-72 w-72 rounded-full bg-gold/95 sm:h-80 sm:w-80"></span>
        <span aria-hidden="true"
            class="deco-float-slow pointer-events-none absolute -bottom-40 -right-28 h-[24rem] w-[24rem] rounded-full bg-gold/95 sm:h-[28rem] sm:w-[28rem]"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute -right-24 top-1/4 h-72 w-72 rounded-full border border-white/10 bg-white/[0.06]"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute -right-10 bottom-1/4 h-40 w-40 rounded-full bg-white/[0.05]"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute left-[12%] top-1/3 h-3 w-3 rounded-full bg-white/40"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute right-[18%] top-[18%] h-2 w-2 rounded-full bg-gold/80"></span>
        <span aria-hidden="true" class="landing-grid pointer-events-none absolute inset-0 opacity-60"></span>

        <header
            class="relative z-10 mx-auto flex w-full max-w-6xl items-center justify-between gap-3 px-5 py-5 sm:px-8">
            <a href="{{ route('landing') }}" class="group flex items-center gap-3">
                <span
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/25 bg-brand p-[6px] transition group-hover:bg-brand/90">
                    <svg viewBox="96 40 320 460" class="h-full w-full" aria-hidden="true" focusable="false">
                        <defs>
                            <mask id="lentera-mark-landing">
                                <rect x="96" y="40" width="320" height="460" fill="#fff" />
                                <circle cx="256" cy="92" r="24" fill="#000" />
                                <rect x="136" y="196" width="240" height="232" rx="24" fill="#000" />
                            </mask>
                        </defs>
                        <g fill="#ffffff" mask="url(#lentera-mark-landing)">
                            <circle cx="256" cy="92" r="44" />
                            <rect x="184" y="124" width="144" height="40" rx="12" />
                            <rect x="104" y="164" width="304" height="296" rx="44" />
                            <rect x="152" y="460" width="208" height="32" rx="12" />
                        </g>
                        <rect x="144" y="200" width="84" height="84" rx="14" fill="#FDB715" />
                        <rect x="284" y="200" width="84" height="84" rx="14" fill="#ffffff" />
                        <rect x="144" y="340" width="84" height="84" rx="14" fill="#ffffff" />
                        <rect x="284" y="340" width="84" height="84" rx="14" fill="#ffffff" />
                    </svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-[13px] font-bold leading-tight tracking-[0.22em] text-white">LENTERA</span>
                    <span class="block truncate text-[10.5px] text-white/55">BPK RI Perwakilan Kalbar</span>
                </span>
            </a>

            @auth
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-[12.5px] font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    Buka Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-[12.5px] font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    Masuk
                </a>
            @endauth
        </header>

        <main class="relative z-10 flex flex-1 items-center justify-center px-4 pb-10 pt-2 sm:px-6">
            <div class="w-full max-w-[580px]">
                <div data-motion-hero
                    class="relative overflow-hidden rounded-[2rem] border border-white/20 bg-white/[0.08] px-6 py-9 text-center shadow-[0_35px_90px_-30px_rgba(0,0,0,0.75)] backdrop-blur-xl sm:px-10 sm:py-11">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-white/60 to-transparent"></span>

                    <div data-motion-item class="relative mx-auto flex h-20 w-20 items-center justify-center">
                        <span aria-hidden="true"
                            class="pulse-ring absolute inset-0 rounded-full border border-gold/60"></span>
                        <span
                            class="relative flex h-16 w-16 items-center justify-center rounded-full border border-white/35 bg-white/10 text-white shadow-inner">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </span>
                    </div>

                    <h1 data-motion-item
                        class="mt-6 text-[2.75rem] font-bold leading-none tracking-[0.16em] text-white sm:text-6xl">
                        LENTERA</h1>
                    <span aria-hidden="true" class="mx-auto mt-4 block h-1.5 w-16 rounded-full bg-gold"></span>

                    <p data-motion-item class="mt-5 text-lg font-semibold leading-snug text-white sm:text-xl">Lensa Tren
                        dan Analisis Pemberitaan</p>
                    <p data-motion-item
                        class="mt-2 text-[12.5px] font-medium tracking-wide text-white/65 sm:text-[13px]">BPK RI
                        Perwakilan Provinsi Kalimantan Barat</p>

                    <div data-motion-item
                        class="mt-7 grid grid-cols-3 divide-x divide-white/10 rounded-2xl border border-white/10 bg-white/[0.05] py-3">
                        @foreach ($stats as $stat)
                            <div class="px-2">
                                <p class="text-lg font-bold leading-tight text-white sm:text-xl">{{ $stat['value'] }}</p>
                                <p class="mt-0.5 text-[10px] font-medium uppercase tracking-wider text-white/50">
                                    {{ $stat['label'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div data-motion-item class="mt-7 space-y-3">
                        <a href="{{ route('pemantau.index') }}"
                            class="group flex w-full items-center justify-center gap-3 rounded-full bg-gold px-6 py-4 text-[14px] font-bold uppercase tracking-[0.14em] text-[#3a2c00] shadow-lg shadow-black/25 transition duration-200 hover:-translate-y-0.5 hover:bg-[#ffc73f] hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#04357f]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <span>Continue As Guest</span>
                            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none"
                                viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>

                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="group flex w-full items-center justify-center gap-3 rounded-full border border-white/70 bg-white/[0.04] px-5 py-4 text-[13px] font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:border-white hover:bg-white hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-[#04357f] sm:text-[13.5px]">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                </svg>
                                <span class="text-center leading-snug">Buka Dashboard Admin</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="group flex w-full items-center justify-center gap-3 rounded-full border border-white/70 bg-white/[0.04] px-5 py-4 text-[13px] font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:border-white hover:bg-white hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-[#04357f] sm:text-[13.5px]">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                                    stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                                <span class="text-center leading-snug">Masuk sebagai Admin atau Superuser</span>
                            </a>
                        @endauth

                        <x-pwa-install label="Instal Aplikasi"
                            class="w-full rounded-full border border-white/30 bg-white/10 px-5 py-3 text-[13px] font-semibold text-white backdrop-blur transition hover:-translate-y-0.5 hover:border-white/60 hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-[#04357f]" />
                    </div>

                    <p class="mt-5 flex items-center justify-center gap-1.5 text-[11px] text-white/50">
                        <span>Pemantauan terbuka untuk publik · area admin khusus Superuser &amp; Admin</span>
                    </p>
                </div>


                <nav data-motion-reveal
                    class="mt-7 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[12.5px] text-white/60"
                    aria-label="Tautan publik">
                    <a href="{{ route('pemantau.news.index') }}" class="transition hover:text-white">Monitoring</a>
                    <span aria-hidden="true" class="text-white/25">·</span>
                    <a href="{{ route('pemantau.analysis') }}" class="transition hover:text-white">Analisis</a>
                    <span aria-hidden="true" class="text-white/25">·</span>
                    <a href="{{ route('pemantau.trend') }}" class="transition hover:text-white">Saluran Pemantauan</a>
                </nav>

                @if ($latest->isNotEmpty())
                    <section data-motion-reveal
                        class="mt-7 rounded-2xl border border-white/15 bg-white/[0.06] p-4 text-left backdrop-blur-sm sm:p-5"
                        aria-labelledby="latest-news-heading">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <h2 id="latest-news-heading"
                                class="text-[10.5px] font-semibold uppercase tracking-[0.18em] text-white/55">
                                Berita Terbaru
                            </h2>
                            <a href="{{ route('pemantau.news.index') }}"
                                class="text-[11.5px] font-medium text-white/65 transition hover:text-white">
                                Lihat arsip
                            </a>
                        </div>

                        <ul class="divide-y divide-white/10">
                            @foreach ($latest as $item)
                                <li class="py-2.5 first:pt-0 last:pb-0">
                                    <a href="{{ route('pemantau.news.show', $item) }}" class="group flex items-start gap-3">
                                        <span class="mt-0.5 shrink-0 text-[10.5px] font-semibold text-white/45">
                                            {{ $item->published_at?->format('d/m/Y') }}
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span
                                                class="line-clamp-2 block text-[12.5px] font-semibold leading-snug text-white/90 transition group-hover:text-gold">
                                                {{ $item->title }}
                                            </span>
                                            <span class="mt-0.5 block truncate text-[10.5px] text-white/45">
                                                {{ $item->media?->name }} · {{ $item->category?->name }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </main>

        <footer class="relative z-10 mx-auto w-full max-w-6xl px-5 pb-6 text-center sm:px-8">
            <span
                class="inline-block rounded-full bg-[#032c68]/80 px-3.5 py-1.5 text-[11px] text-white/80 backdrop-blur-sm">
                © {{ now()->year }} BPK RI Perwakilan Provinsi Kalimantan Barat · LENTERA
            </span>
        </footer>
    </div>

    <x-pwa-status />
</body>

</html>