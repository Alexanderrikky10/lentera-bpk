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
    <title>Offline — {{ config('app.name') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6">
        <main class="w-full max-w-[30rem] rounded-2xl border border-line bg-white p-6 sm:p-8">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand p-[6px]">
                    <svg viewBox="96 40 320 460" class="h-full w-full" aria-hidden="true" focusable="false">
                        <defs>
                            <mask id="lentera-mark-offline">
                                <rect x="96" y="40" width="320" height="460" fill="#fff"/>
                                <circle cx="256" cy="92" r="24" fill="#000"/>
                                <rect x="136" y="196" width="240" height="232" rx="24" fill="#000"/>
                            </mask>
                        </defs>
                        <g fill="#ffffff" mask="url(#lentera-mark-offline)">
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
                <div class="min-w-0">
                    <p class="text-[13px] font-bold leading-tight tracking-[0.2em] text-ink">LENTERA</p>
                    <p class="truncate text-[11px] text-muted-soft">BPK RI Perwakilan Kalimantan Barat</p>
                </div>
            </div>

            <div class="mt-6 flex items-center gap-2">
                <span class="rounded-lg bg-gold/25 px-2 py-1 text-[11px] font-semibold text-ink">Offline</span>
                <span class="text-[10.5px] font-semibold uppercase tracking-widest text-muted-soft">Tanpa koneksi</span>
            </div>

            <h1 class="mt-3 text-[22px] font-bold leading-tight tracking-tight text-ink">Anda sedang offline</h1>
            <p class="mt-2 text-[13px] leading-relaxed text-muted">
                Perangkat ini tidak terhubung ke internet. Halaman publik yang sudah pernah dibuka masih bisa
                dibaca dari simpanan perangkat, sedangkan area admin membutuhkan koneksi.
            </p>

            <ul class="mt-4 space-y-1.5 text-[12.5px] leading-relaxed text-muted">
                <li class="flex items-start gap-2">
                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand"></span>
                    <span>Periksa kabel jaringan, Wi-Fi, atau data seluler Anda.</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand"></span>
                    <span>Muat ulang halaman ini setelah koneksi kembali.</span>
                </li>
            </ul>

            <div class="mt-6 flex flex-wrap items-center gap-2">
                <a href="{{ url('/') }}" class="btn-primary">Coba lagi</a>
                <a href="{{ route('pemantau.index') }}" class="btn-secondary">Mode pemantau</a>
            </div>
        </main>

        <p class="mt-5 text-center text-[11px] text-muted-soft">
            © {{ now()->year }} BPK RI Perwakilan Provinsi Kalimantan Barat · LENTERA
        </p>
    </div>
</body>
</html>
