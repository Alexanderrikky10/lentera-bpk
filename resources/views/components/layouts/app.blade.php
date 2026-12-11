@props(['title' => null, 'subtitle' => null, 'monitor' => false])

@if ($monitor)
    <x-layouts.monitor :title="$title" :subtitle="$subtitle">
        {{ $slot }}
    </x-layouts.monitor>
@else

@php
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', (string) ($user?->name ?? 'L')))
        ->filter()
        ->take(2)
        ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/icons/favicon-16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/apple-touch-icon.png">
    <x-pwa-head />
    <title>{{ $title ? $title.' — '.config('app.name') : config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/pwa.js'])
</head>
<body
    x-data="{ sidebarOpen: false, searchOpen: false }"
    x-on:keydown.escape.window="sidebarOpen = false; searchOpen = false"
    x-bind:class="sidebarOpen ? 'overflow-hidden lg:overflow-visible' : ''"
    class="min-h-screen bg-white text-ink antialiased"
>
    <div class="shell">
        {{-- Lapisan gelap di belakang drawer navigasi mobile --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition-opacity duration-200 ease-out"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-150 ease-in"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-on:click="sidebarOpen = false"
            aria-hidden="true"
            class="fixed inset-0 z-40 bg-ink/45 backdrop-blur-[2px] lg:hidden"
        ></div>

        <aside
            id="mobile-sidebar"
            aria-label="Navigasi utama"
            x-bind:style="sidebarOpen ? 'translate: 0px' : ''"
            class="fixed inset-y-0 left-0 z-50 flex w-[17.5rem] max-w-[85vw] -translate-x-full flex-col overflow-y-auto border-r border-line bg-white px-4 py-5 shadow-2xl transition-transform duration-300 ease-out lg:sticky lg:top-0 lg:z-auto lg:h-screen lg:w-64 lg:shrink-0 lg:translate-x-0 lg:overflow-y-auto lg:shadow-none"
        >
            <div class="flex items-center gap-2.5 px-1">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-brand p-[5px]">
                    <svg viewBox="96 40 320 460" class="h-full w-full" aria-hidden="true" focusable="false">
                        <defs>
                            <mask id="lentera-mark-app">
                                <rect x="96" y="40" width="320" height="460" fill="#fff"/>
                                <circle cx="256" cy="92" r="24" fill="#000"/>
                                <rect x="136" y="196" width="240" height="232" rx="24" fill="#000"/>
                            </mask>
                        </defs>
                        <g fill="#ffffff" mask="url(#lentera-mark-app)">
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
                <span class="text-[15px] font-bold tracking-tight text-ink">LENTERA</span>

                <button
                    type="button"
                    x-on:click="sidebarOpen = false"
                    aria-label="Tutup menu"
                    class="ml-auto flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-muted transition hover:bg-black/[0.05] hover:text-ink active:scale-95 lg:hidden"
                >
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <p class="mt-2 flex items-center gap-1.5 px-1 text-[11px] text-muted-soft">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#2f8f5b]"></span>
                <span class="truncate">
                    Masuk sebagai <span class="font-semibold text-ink">{{ $user?->name }}</span>
                    · {{ $user?->role?->label() }}
                </span>
            </p>

            <div class="mt-5 flex items-center gap-2.5 rounded-xl bg-ink px-3 py-2.5 text-white">
                <svg class="h-4 w-4 shrink-0 text-white/70" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                </svg>
                <div class="min-w-0">
                    <p class="truncate text-[12px] font-semibold leading-tight">BPK RI Kalbar</p>
                    <p class="truncate text-[11px] text-white/60">Perwakilan Prov. Kalimantan Barat</p>
                </div>
            </div>

            <p class="mt-6 px-1 text-[11px] font-semibold uppercase tracking-widest text-muted-soft">Menu</p>

            <nav class="mt-2 space-y-1">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    Dashboard
                </x-nav-link>

                <x-nav-link :href="route('news.index')" :active="request()->routeIs('news.*')">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z" />
                    </svg>
                    Monitoring Berita
                </x-nav-link>

                <x-nav-link :href="route('analysis.index')" :active="request()->routeIs('analysis.*')">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                    </svg>
                    Analisis
                </x-nav-link>

                <x-nav-link :href="route('trends.index')" :active="request()->routeIs('trends.*')">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                    </svg>
                    Trend Berita
                </x-nav-link>

                <x-nav-link :href="route('clustering.index')" :active="request()->routeIs('clustering.*')">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25z" />
                    </svg>
                    Clustering
                </x-nav-link>

                <x-nav-link :href="route('lensa.index')" :active="request()->routeIs('lensa.*')">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    Lensa
                </x-nav-link>
            </nav>

            <p class="mt-5 px-1 text-[11px] font-semibold uppercase tracking-widest text-muted-soft">Pengaturan</p>

            <nav class="mt-2 space-y-1">
                <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                    </svg>
                    Kategori
                </x-nav-link>

                @if ($user?->isSuperuser())
                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        Pengguna
                    </x-nav-link>
                @endif
            </nav>

            <div class="mt-auto pt-5">
                <div class="flex items-center gap-2.5 rounded-xl border border-line px-3 py-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand/10 text-[11px] font-semibold text-brand">
                        {{ $initials }}
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13px] font-semibold text-ink">{{ $user?->name }}</p>
                        <p class="truncate text-[11px] text-muted-soft">{{ $user?->role?->label() }}</p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            title="Keluar"
                            class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-black/[0.05] hover:text-ink"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-line bg-white/95 backdrop-blur">
                <div class="flex items-center gap-2.5 px-4 py-3 sm:px-6 sm:py-4 lg:gap-3 lg:px-7 lg:py-5">
                    {{-- Tombol hamburger: hanya tampil di layar kecil --}}
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        x-bind:aria-expanded="sidebarOpen ? 'true' : 'false'"
                        aria-controls="mobile-sidebar"
                        aria-label="Buka menu navigasi"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-black/10 text-ink transition hover:bg-black/[0.04] active:scale-95 lg:hidden"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="min-w-0 flex-1">
                        <h1 class="truncate text-lg font-bold tracking-tight text-ink sm:text-xl">{{ $title }}</h1>

                        @if ($subtitle)
                            <p class="mt-0.5 truncate text-[12px] text-muted-soft sm:text-[13px]">{{ $subtitle }}</p>
                        @endif
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <form
                            method="GET"
                            action="{{ route('search.index') }}"
                            class="hidden items-center gap-2 rounded-xl border border-black/10 px-3 py-2 focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/15 md:flex"
                            role="search"
                        >
                            <svg class="h-4 w-4 text-muted-soft" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <input
                                type="search"
                                name="q"
                                value="{{ request()->routeIs('search.*', 'news.*') ? request('q') : '' }}"
                                placeholder="Cari berita, kategori, isu, lensa…"
                                aria-label="Pencarian global"
                                class="w-36 bg-transparent text-[13px] text-ink placeholder:text-muted-soft focus:outline-none sm:w-48"
                            >
                        </form>

                        {{-- Tombol pencarian khusus mobile --}}
                        <button
                            type="button"
                            x-on:click="searchOpen = ! searchOpen"
                            x-bind:aria-expanded="searchOpen ? 'true' : 'false'"
                            aria-controls="mobile-search"
                            aria-label="Buka pencarian"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-black/10 text-ink transition hover:bg-black/[0.04] active:scale-95 md:hidden"
                        >
                            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                        </button>

                        <div class="flex items-center gap-2 rounded-xl border border-black/10 px-2 py-1.5 sm:px-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand/10 text-[10px] font-semibold text-brand">
                                {{ $initials }}
                            </span>
                            <span class="hidden max-w-[10rem] truncate text-[13px] font-semibold text-ink sm:block">{{ $user?->name }}</span>
                            <span class="hidden rounded-md bg-black/[0.05] px-1.5 py-0.5 text-[10px] font-medium text-muted sm:inline">{{ $user?->role?->label() }}</span>
                        </div>
                    </div>
                </div>

                {{-- Panel pencarian yang bisa dibuka-tutup di layar kecil --}}
                <div
                    id="mobile-search"
                    x-show="searchOpen"
                    x-cloak
                    x-transition:enter="transition duration-150 ease-out"
                    x-transition:enter-start="-translate-y-1 opacity-0"
                    x-transition:enter-end="translate-y-0 opacity-100"
                    x-transition:leave="transition duration-100 ease-in"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="border-t border-line px-4 pb-3 pt-2.5 sm:px-6 md:hidden"
                >
                    <form
                        method="GET"
                        action="{{ route('search.index') }}"
                        role="search"
                        class="flex items-center gap-2 rounded-xl border border-black/10 px-3 py-2 focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/15"
                    >
                        <svg class="h-4 w-4 shrink-0 text-muted-soft" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input
                            type="search"
                            name="q"
                            value="{{ request()->routeIs('search.*', 'news.*') ? request('q') : '' }}"
                            placeholder="Cari berita, kategori, isu, lensa…"
                            aria-label="Pencarian global"
                            class="w-full min-w-0 bg-transparent text-[13px] text-ink placeholder:text-muted-soft focus:outline-none"
                        >
                        <button type="submit" class="shrink-0 rounded-lg bg-brand px-3 py-1.5 text-[12px] font-semibold text-white transition hover:bg-brand/90">
                            Cari
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-4 py-5 sm:px-6 lg:px-7 lg:py-6">
                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-brand/20 bg-brand/[0.06] px-4 py-3 text-[13px] font-medium text-brand">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <x-pwa-status />
</body>
</html>
@endif
