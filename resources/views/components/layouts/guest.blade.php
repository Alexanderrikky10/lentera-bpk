@props(['title' => null])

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
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/public-motion.js', 'resources/js/pwa.js'])
</head>
<body class="min-h-screen bg-[#04357f] text-white antialiased">
    <div class="landing-bg relative flex min-h-screen flex-col overflow-hidden">
        {{-- Dekorasi latar yang sama dengan beranda publik --}}
        <span aria-hidden="true" class="deco-float pointer-events-none absolute -left-28 -top-32 h-72 w-72 rounded-full bg-gold/95 sm:h-80 sm:w-80"></span>
        <span aria-hidden="true" class="deco-float-slow pointer-events-none absolute -bottom-40 -right-28 h-[24rem] w-[24rem] rounded-full bg-gold/95 sm:h-[28rem] sm:w-[28rem]"></span>
        <span aria-hidden="true" class="pointer-events-none absolute -right-24 top-1/4 h-72 w-72 rounded-full border border-white/10 bg-white/[0.06]"></span>
        <span aria-hidden="true" class="landing-grid pointer-events-none absolute inset-0 opacity-60"></span>

        <main class="relative z-10 flex flex-1 items-center justify-center px-4 py-10 sm:px-6">
            {{ $slot }}
        </main>

        <footer class="relative z-10 px-4 pb-6 text-center">
            <span class="inline-block rounded-full bg-[#032c68]/80 px-3.5 py-1.5 text-[11px] text-white/80 backdrop-blur-sm">
                © {{ now()->year }} BPK RI Perwakilan Provinsi Kalimantan Barat · LENTERA
            </span>
        </footer>
    </div>

    <x-pwa-status />
</body>
</html>
